<?php

namespace App\Http\Controllers;

use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\User;
use App\Models\ContatoModel;

class RelatorioController extends Controller
{
    // PDF Usuarios
    public function userPdf()
    {
        $user = User::all();

        $dados = compact("user");

        $pdf = PDF::loadView("relatorios.user_pdf", $dados);

        return $pdf->download("user_pdf.pdf"); // Faz o download do PDF

        // return $pdf->stream('documento.pdf'); // Exibe o PDF no navegador
    }
    // PDF Contato
    public function contatoPdf()
    {
        $Contato = ContatoModel::all();

        $dados = compact("Contato");

        $pdf = PDF::loadView("relatorios.Contato_pdf", $dados);

        return $pdf->download("Contato_pdf.pdf"); // Faz o download do PDF

        // return $pdf->stream('documento.pdf'); // Exibe o PDF no navegador
    }
    public function userCsv()
    {
        $usuarios = User::query()->select(
            "id",
            "name",
            "email",
            "sexo",
            "nivel_acesso",
            "created_at",
        );

        return $this->csv(
            "user_csv.csv",
            ["ID", "Nome", "Email", "Sexo", "Nível Acesso", "Criado em"],
            $usuarios
                ->lazyById()
                ->map(
                    fn(User $user) => [
                        $user->id,
                        $user->name,
                        $user->email,
                        $user->sexo ?: "N/I",
                        $user->nivel_acesso == 0
                            ? "Administrador"
                            : "Usuário Comum",
                        date("d/m/Y H:i", strtotime($user->created_at)),
                    ],
                ),
        );
    }

    public function contatoCsv()
    {
        $contatos = ContatoModel::query()->select(
            "idContato",
            "nomeContato",
            "emailContato",
            "mensagemContato",
            "created_at",
        );

        return $this->csv(
            "contato_csv.csv",
            ["ID", "Nome", "Email", "Mensagem", "Data"],
            $contatos
                ->lazyById(column: "idContato")
                ->map(
                    fn(ContatoModel $contato) => [
                        $contato->idContato,
                        $contato->nomeContato,
                        $contato->emailContato,
                        $contato->mensagemContato,
                        $contato->created_at
                            ? date("d/m/Y H:i", strtotime($contato->created_at))
                            : "",
                    ],
                ),
        );
    }

    private function csv(string $filename, array $headers, iterable $rows)
    {
        return response()->streamDownload(
            function () use ($headers, $rows) {
                $output = fopen("php://output", "w");

                try {
                    fputcsv($output, $headers, ";", '"', "");

                    foreach ($rows as $row) {
                        fputcsv(
                            $output,
                            array_map($this->safeCsvCell(...), $row),
                            ";",
                            '"',
                            "",
                        );
                    }
                } finally {
                    fclose($output);
                }
            },
            $filename,
            ["Content-Type" => "text/csv; charset=UTF-8"],
        );
    }

    private function safeCsvCell(mixed $value): mixed
    {
        if (
            is_string($value) &&
            preg_match('/^(?:[\t\r\n]|[\p{Z}\p{C}]*[=+@＝＋＠\-－])/u', $value)
        ) {
            return "'" . $value;
        }

        return $value;
    }
}
