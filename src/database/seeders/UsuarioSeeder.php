<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Carbon\Carbon;

class UsuarioSeeder extends Seeder
{
    /**
     * Popula a tabela users com dados de teste.
     *
     * @return void
     */
    public function run()
    {
        if (!app()->environment("local", "testing")) {
            throw new \RuntimeException(
                "Use os dados de demonstração apenas em ambiente local ou de teste.",
            );
        }

        $nomesFemininos = [
            "Maria",
            "Ana",
            "Juliana",
            "Beatriz",
            "Camila",
            "Patrícia",
            "Mariana",
            "Amanda",
            "Larissa",
            "Fernanda",
            "Aline",
            "Vanessa",
            "Renata",
            "Priscila",
            "Daniela",
            "Carolina",
            "Isabela",
            "Bianca",
            "Tatiana",
            "Natália",
            "Letícia",
            "Sabrina",
            "Adriana",
            "Cristina",
            "Elaine",
        ];

        $nomes = [
            "João Silva",
            "Maria Santos",
            "Pedro Oliveira",
            "Ana Costa",
            "Carlos Souza",
            "Juliana Lima",
            "Fernando Alves",
            "Beatriz Rocha",
            "Ricardo Martins",
            "Camila Ferreira",
            "Lucas Pereira",
            "Patrícia Gomes",
            "Rafael Barbosa",
            "Mariana Ribeiro",
            "Thiago Carvalho",
            "Amanda Araújo",
            "Bruno Dias",
            "Larissa Monteiro",
            "Gabriel Cardoso",
            "Fernanda Castro",
            "Rodrigo Pinto",
            "Aline Correia",
            "Marcelo Teixeira",
            "Vanessa Moreira",
            "Diego Nascimento",
            "Renata Freitas",
            "Felipe Cavalcanti",
            "Priscila Mendes",
            "Gustavo Ramos",
            "Daniela Vieira",
            "André Campos",
            "Carolina Duarte",
            "Matheus Rodrigues",
            "Isabela Nunes",
            "Leonardo Santana",
            "Bianca Azevedo",
            "Vinicius Lopes",
            "Tatiana Melo",
            "Henrique Cunha",
            "Natália Farias",
            "Paulo Batista",
            "Letícia Moraes",
            "Fábio Rezende",
            "Sabrina Barros",
            "Alexandre Pires",
            "Adriana Soares",
            "Leandro Macedo",
            "Cristina Fonseca",
            "Márcio Viana",
            "Elaine Borges",
        ];

        $usuarios = [];
        $contas = Validator::make(config("demo"), [
            "admin_email" =>
                "nullable|required_with:admin_password|email|max:255|different:user_email|unique:users,email",
            "admin_password" =>
                "nullable|required_with:admin_email|string|min:12|max:72",
            "user_email" =>
                "nullable|required_with:user_password|email|max:255|unique:users,email",
            "user_password" =>
                "nullable|required_with:user_email|string|min:12|max:72",
        ])->validate();

        foreach (["admin" => 0, "user" => 1] as $tipo => $nivel) {
            $email = $contas[$tipo . "_email"] ?? null;
            if ($email === null || $email === "") {
                continue;
            }

            $senha = $contas[$tipo . "_password"];
            if (strlen($senha) > 72) {
                throw new \InvalidArgumentException(
                    "A senha de demonstração deve ter no máximo 72 bytes.",
                );
            }

            $usuarios[] = [
                "name" =>
                    $nivel === 0
                        ? "Administrador de demonstração"
                        : "Usuário de demonstração",
                "email" => $email,
                "password" => Hash::make($senha),
                "sexo" => "N/I",
                "nivel_acesso" => $nivel,
                "created_at" => Carbon::now(),
                "updated_at" => Carbon::now(),
            ];
        }

        // Cria 60 usuários de teste com chance de sexo "Não informado"
        for ($i = 0; $i < 60; $i++) {
            $diasAtras = rand(0, 365);
            $dataRegistro = Carbon::now()->subDays($diasAtras);

            $nomeCompleto = $nomes[$i % count($nomes)] . " " . ($i + 1);
            $primeiroNome = explode(" ", $nomes[$i % count($nomes)])[0];
            $email = Str::uuid() . "@example.test";

            // Determina o sexo com chance de "Não informado"
            $chance = rand(1, 100);
            if ($chance <= 10) {
                // 10% de chance
                $sexoUsuario = "N/I";
            } elseif (in_array($primeiroNome, $nomesFemininos)) {
                $sexoUsuario = "Feminino";
            } else {
                $sexoUsuario = "Masculino";
            }

            $usuarios[] = [
                "name" => $nomeCompleto,
                "email" => $email,
                "password" => Hash::make(Str::random(40)),
                "sexo" => $sexoUsuario,
                "nivel_acesso" => 1,
                "created_at" => $dataRegistro,
                "updated_at" => $dataRegistro,
            ];
        }

        DB::table("users")->insert($usuarios);

        $this->command?->info(
            count($usuarios) . " usuários de demonstração criados.",
        );
    }
}
