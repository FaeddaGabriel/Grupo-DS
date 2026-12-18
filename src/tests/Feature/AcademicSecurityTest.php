<?php

namespace Tests\Feature;

use App\Models\ContatoModel;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class AcademicSecurityTest extends TestCase
{
    use RefreshDatabase;

    private const REPORTS = [
        "/user-pdf" => "user_pdf.pdf",
        "/Contato-pdf" => "Contato_pdf.pdf",
        "/user-csv" => "user_csv.csv",
        "/contato-csv" => "contato_csv.csv",
    ];

    protected function beforeRefreshingDatabase(): void
    {
        if (
            config("database.default") !== "sqlite" ||
            config("database.connections.sqlite.database") !== ":memory:" ||
            config("database.connections.sqlite.url")
        ) {
            throw new \RuntimeException(
                "Use um banco SQLite em memória para estes testes.",
            );
        }
    }

    public function test_only_administrators_can_download_all_reports(): void
    {
        foreach (self::REPORTS as $url => $name) {
            $this->get($url)->assertRedirect(route("login"));
        }

        $this->actingAs(User::factory()->create(["nivel_acesso" => 1]));
        foreach (self::REPORTS as $url => $name) {
            $this->get($url)->assertRedirect(route("home"));
        }

        $this->actingAs(User::factory()->create(["nivel_acesso" => 0]));
        foreach (self::REPORTS as $url => $name) {
            $this->get($url)->assertOk()->assertDownload($name);
        }
    }

    public function test_csv_round_trips_text_and_neutralizes_formulas(): void
    {
        $this->actingAs(
            User::factory()->create([
                "nivel_acesso" => 0,
                "name" => "  =1+1",
            ]),
        );

        $message = "Linha 1; \"aspas\"\nLinha 2";
        ContatoModel::create([
            "nomeContato" => "+1",
            "emailContato" => "contato@example.test",
            "mensagemContato" => $message,
        ]);

        $contacts = $this->csvRows("/contato-csv");
        $this->assertSame(
            ["ID", "Nome", "Email", "Mensagem", "Data"],
            $contacts[0],
        );
        $this->assertSame(
            ["1", "'+1", "contato@example.test", $message, ""],
            $contacts[1],
        );

        $users = $this->csvRows("/user-csv");
        $this->assertSame(
            ["ID", "Nome", "Email", "Sexo", "Nível Acesso", "Criado em"],
            $users[0],
        );
        $this->assertSame("'  =1+1", $users[1][1]);
    }

    public function test_csv_protects_leading_controls_and_unicode_formulas_without_changing_plain_text(): void
    {
        $this->actingAs(User::factory()->create(["nivel_acesso" => 0]));

        $cases = [
            ["  =1+1", "'  =1+1"],
            ["\tTexto", "'\tTexto"],
            ["\nTexto", "'\nTexto"],
            ["\r\nTexto", "'\r\nTexto"],
            [" \tTexto", "' \tTexto"],
            [" \r\nTexto", "' \r\nTexto"],
            [" \t\r\n -1", "' \t\r\n -1"],
            [" \u{FEFF}@valor", "' \u{FEFF}@valor"],
            ["　＝1", "'　＝1"],
            ["＋1", "'＋1"],
            ["－1", "'－1"],
            ["＠valor", "'＠valor"],
            ['Texto; com "aspas"', 'Texto; com "aspas"'],
            ["Texto\ncom quebra", "Texto\ncom quebra"],
            ["  Texto comum", "  Texto comum"],
        ];

        foreach ($cases as $index => [$message, $expected]) {
            ContatoModel::create([
                "nomeContato" => "Caso " . $index,
                "emailContato" => "caso" . $index . "@example.test",
                "mensagemContato" => $message,
            ]);
        }

        $rows = $this->csvRows("/contato-csv");
        $this->assertSame(
            array_column($cases, 1),
            array_column(array_slice($rows, 1), 3),
        );
    }

    public function test_contact_rejects_invalid_input_and_saves_valid_input(): void
    {
        $this->from("/Contato")
            ->post("/Contato/inserir", [
                "txContEmail" => "invalido",
                "txContMsg" => str_repeat("a", 5001),
            ])
            ->assertRedirect("/Contato")
            ->assertSessionHasErrors([
                "txContNome",
                "txContEmail",
                "txContMsg",
            ]);
        $this->assertDatabaseCount("tbcontato", 0);

        $this->post("/Contato/inserir", [
            "txContNome" => "Pessoa fictícia",
            "txContEmail" => "contato@example.test",
            "txContMsg" => "Mensagem fictícia.",
        ])->assertRedirect("/Contato");
        $this->assertDatabaseHas("tbcontato", [
            "emailContato" => "contato@example.test",
        ]);
    }

    public function test_registration_requires_a_long_password_and_creates_only_regular_users(): void
    {
        $data = [
            "txNome" => "Pessoa fictícia",
            "txEmail" => "cadastro@example.test",
            "txSenha" => "curta",
            "txSexo" => "N/I",
            "nivel_acesso" => 0,
        ];
        $this->from("/Cadastro")
            ->post("/Cadastro/inserir", $data)
            ->assertSessionHasErrors("txSenha")
            ->assertSessionMissing("_old_input.txSenha");

        $data["txSenha"] = str_repeat("á", 37);
        $this->from("/Cadastro")
            ->post("/Cadastro/inserir", $data)
            ->assertSessionHasErrors("txSenha");

        $data["txSenha"] = "frase de teste para cadastro";
        $this->post("/Cadastro/inserir", $data)->assertRedirect(route("login"));
        $user = User::where("email", $data["txEmail"])->firstOrFail();
        $this->assertEquals(1, $user->nivel_acesso);
        $this->assertTrue(Hash::check($data["txSenha"], $user->password));
    }

    public function test_login_throttles_failures_for_the_same_account_and_ip(): void
    {
        $password = "frase de teste para login";
        $user = User::factory()->create(["password" => Hash::make($password)]);
        for ($attempt = 0; $attempt < 5; $attempt++) {
            $this->post("/Login", [
                "email" => $user->email,
                "password" => "incorreta",
            ])
                ->assertRedirect(route("login"))
                ->assertSessionMissing("_old_input.password");
        }

        $this->post("/Login", [
            "email" => strtoupper($user->email),
            "password" => $password,
        ])
            ->assertRedirect(route("login"))
            ->assertSessionHasErrors("login");
        $this->assertGuest();

        $this->travel(61)->seconds();
        $this->post("/Login", [
            "email" => $user->email,
            "password" => $password,
        ])->assertRedirect("/");
        $this->assertAuthenticatedAs($user);
    }

    public function test_logout_discards_session_data_and_rotates_csrf_token(): void
    {
        $this->actingAs(User::factory()->create());
        $this->withSession(["old_data" => "fixture"]);
        $oldId = session()->getId();
        $oldToken = session()->token();

        $this->post("/logout")
            ->assertRedirect("/")
            ->assertSessionMissing("old_data");
        $this->assertGuest();
        $this->assertNotSame($oldId, session()->getId());
        $this->assertNotSame($oldToken, session()->token());
    }

    public function test_profile_upload_requires_authentication_and_rejects_svg_and_oversized_images(): void
    {
        Storage::fake("public");
        $this->put("/perfil/foto")->assertRedirect(route("login"));
        $this->postJson("/api/perfil/foto")->assertUnauthorized();

        $user = User::factory()->create();
        $other = User::factory()->create();
        $this->actingAs($user);

        $this->from("/Perfil")
            ->put("/perfil/foto", [
                "foto" => UploadedFile::fake()->createWithContent(
                    "foto.svg",
                    '<svg xmlns="http://www.w3.org/2000/svg"/>',
                ),
            ])
            ->assertSessionHasErrors("foto");

        Sanctum::actingAs($user);
        $this->postJson("/api/perfil/foto", [
            "foto" => $this->png()->size(2049),
        ])
            ->assertUnprocessable()
            ->assertJsonValidationErrors("foto");

        $this->post("/api/perfil/foto", [
            "foto" => $this->png(),
            "user_id" => $other->id,
        ])->assertRedirect(route("perfil"));
        Storage::disk("public")->assertExists($user->fresh()->foto_perfil);
        $this->assertNull($other->fresh()->foto_perfil);
    }

    public function test_demo_users_have_no_default_admin_and_accept_an_explicit_local_account(): void
    {
        config(["demo" => []]);
        $this->seed(\Database\Seeders\UsuarioSeeder::class);
        $this->assertDatabaseCount("users", 60);
        $this->assertDatabaseMissing("users", ["nivel_acesso" => 0]);

        $password = "frase de teste para o administrador";
        config([
            "demo" => [
                "admin_email" => "admin@example.test",
                "admin_password" => $password,
            ],
        ]);
        $this->seed(\Database\Seeders\UsuarioSeeder::class);
        $admin = User::where("email", "admin@example.test")->firstOrFail();
        $this->assertEquals(0, $admin->nivel_acesso);
        $this->assertTrue(Hash::check($password, $admin->password));
    }

    private function csvRows(string $url): array
    {
        $response = $this->get($url)->assertOk();
        $file = fopen("php://memory", "w+");
        fwrite($file, $response->streamedContent());
        rewind($file);
        $rows = [];
        while (($row = fgetcsv($file, null, ";", '"', "")) !== false) {
            $rows[] = $row;
        }
        fclose($file);
        return $rows;
    }

    private function png(): UploadedFile
    {
        return UploadedFile::fake()->createWithContent(
            "foto.png",
            base64_decode(
                "iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8/x8AAwMCAO+jN1sAAAAASUVORK5CYII=",
            ),
        );
    }
}
