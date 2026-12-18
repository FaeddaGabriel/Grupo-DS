# Instalação e configuração no Windows/XAMPP

O roteiro usa PowerShell e um banco descartável dedicado ao SportsKing. Em um computador compartilhado, use uma pasta de trabalho própria.

## Pré-requisitos

- Git para Windows, PHP **8.2 ou 8.3** com Composer **2.x** e XAMPP com MySQL/MariaDB. Use `php -v`, `where.exe php` e `php --ini` para conferir qual PHP o terminal utiliza. Algumas dependências do lockfile exigem PHP 8.2 ou superior.
- Node.js **22 LTS** e npm. A instalação na raiz prepara as ferramentas de desenvolvimento, incluindo Husky e Prettier.
- Extensões PHP para Laravel e relatórios: Ctype, cURL, DOM, Fileinfo, Filter, Hash, Mbstring, OpenSSL, PCRE, PDO, Session, Tokenizer, XML e `pdo_mysql`. ZIP facilita a instalação com Composer. Habilite `pdo_sqlite` no PHP da CLI para os testes em memória.
- Para usar o phpMyAdmin, inicie também o Apache pelo painel do XAMPP. Para servir a aplicação com Artisan basta iniciar o MySQL/MariaDB.

Confira os requisitos na [documentação do Laravel 10](https://laravel.com/docs/10.x/deployment#server-requirements).

## Preparar a cópia e o banco

Clone em uma pasta nova e execute o restante na raiz do repositório.

```powershell
git clone https://github.com/FaeddaGabriel/Grupo-DS.git
if ($LASTEXITCODE -ne 0) { throw "Falha ao clonar o SportsKing." }
Set-Location Grupo-DS
```

Crie um banco local vazio chamado `bdsportskings` pelo phpMyAdmin ou pelo cliente SQL. Prefira uma conta de banco dedicada com permissões nesse banco. O bloco abaixo instala as versões fixadas e copia o modelo uma única vez.

```powershell
$ErrorActionPreference = 'Stop'
npm ci
if ($LASTEXITCODE -ne 0) { throw "Falha ao instalar as ferramentas JavaScript." }
composer --working-dir=src install
if ($LASTEXITCODE -ne 0) { throw "Falha ao instalar as dependências PHP." }
if (-not (Test-Path 'src/.env')) {
    Copy-Item 'src/.env.example' 'src/.env'
}
```

No `src/.env`, confira `DB_CONNECTION=mysql`, host, porta, nome do banco, usuário e senha antes de prosseguir. Alterações em `src/.env` são locais. Use `APP_DEBUG=true` apenas para depuração temporária com o servidor limitado a `127.0.0.1`, sem túnel. Volte a `APP_DEBUG=false` ao terminar.

```powershell
$ErrorActionPreference = 'Stop'
$chaves = @(Get-Content 'src/.env' | Where-Object { $_ -match '^\s*APP_KEY\s*=' })
if ($chaves.Count -ne 1) { throw "O .env deve conter exatamente uma linha APP_KEY." }
if ($chaves[0] -match "^\s*APP_KEY\s*=\s*(?:''|`"`")?\s*$") {
    php src/artisan key:generate
    if ($LASTEXITCODE -ne 0) { throw "Falha ao gerar a APP_KEY." }
}
php src/artisan migrate
if ($LASTEXITCODE -ne 0) { throw "Falha ao migrar o banco local." }
if (-not (Test-Path 'src/public/storage')) {
    php src/artisan storage:link
    if ($LASTEXITCODE -ne 0) { throw "Falha ao criar o link para as fotos." }
}
```

Cada instalação precisa de uma `APP_KEY` exclusiva. Preserve a chave já gerada ao reutilizar a instalação. Se o link de armazenamento falhar no Windows, confira o Modo de Desenvolvedor ou as permissões da conta.

## Dados demonstrativos opcionais

As migrations criam as tabelas. Para preencher um **banco local descartável** com dados fictícios, execute `php src/artisan db:seed` separadamente. Os usuários gerados para os gráficos recebem senhas aleatórias. Para criar uma conta com acesso conhecido, preencha no `src/.env` o par `DEMO_ADMIN_EMAIL` e `DEMO_ADMIN_PASSWORD`, ou o par `DEMO_USER_EMAIL` e `DEMO_USER_PASSWORD` para um usuário comum. Use e-mails fictícios distintos e senhas exclusivas com pelo menos 12 caracteres e até 72 bytes. Coloque os valores entre aspas no `.env` quando exigido pela sintaxe do arquivo.

Pares vazios não criam contas de acesso. A rotina insere dados novos a cada execução, então use-a preferencialmente uma vez por banco descartável. Se uma conta já existe, alterar o `.env` não muda sua senha no banco. Nunca use dados, e-mails ou senhas pessoais nessas demonstrações.

## Iniciar e encerrar

Na raiz do projeto, com o banco local ativo, execute em um terminal dedicado.

```powershell
php src/artisan serve --host=127.0.0.1 --port=8000
```

Abra [http://127.0.0.1:8000](http://127.0.0.1:8000). Para encerrar, pressione **Ctrl+C** no terminal onde iniciou o SportsKing. Encerre os módulos do XAMPP pelo painel quando nenhum outro projeto precisar deles. Para formatar manualmente, use `npm run format` na raiz. Esse comando percorre a pasta `src`. Use `npm run format:check` para verificar sem editar.
