# Testes da API

## Roteiro manual com Postman

Use uma instalação local descartável e escolha explicitamente uma **conta comum de demonstração**. Configure o par `DEMO_USER_*` conforme o [guia de instalação](instalacao-e-configuracao.md) ou crie uma conta fictícia pelo cadastro local.

1. Na raiz, execute `php src/artisan tinker`. Busque a conta escolhida e gere um token temporário.

   ```php
   $user = App\Models\User::where(
     "email",
     "<e-mail da sua conta fictícia>",
   )->firstOrFail();
   $token = $user->createToken("postman-sportsking", ["*"], now()->addHour());
   $token->accessToken->id;
   $token->plainTextToken;
   ```

   Guarde o ID e use localmente o valor do token. Evite salvá-lo em coleção compartilhada, captura de tela ou arquivo versionado.

2. No Postman, configure `Authorization: Bearer <token local>` e `Accept: application/json`. Faça `GET http://127.0.0.1:8000/api/user` para conferir a conta. A rota retorna JSON com o usuário autenticado e omite senha e token de lembrança.
3. Envie `POST http://127.0.0.1:8000/api/perfil/foto`. Em **Body → form-data**, selecione tipo **File** e campo `foto`. Use JPEG, PNG, GIF ou WebP com no máximo 2 MiB. Deixe o Postman definir o cabeçalho multipart. Desative o seguimento automático de redirecionamentos para observar a resposta original.

| Situação                                                                   | Resposta produzida                                                                                                 |
| -------------------------------------------------------------------------- | ------------------------------------------------------------------------------------------------------------------ |
| Foto válida                                                                | HTTP 302 para a rota web `/Perfil`. No navegador, o fluxo web usa a sessão para exibir a confirmação.              |
| Arquivo ausente, fora dos tipos permitidos ou acima do limite de validação | HTTP 422 com erro em `errors.foto` ao pedir JSON. Limites anteriores do servidor/PHP também podem recusar o corpo. |
| Token ausente, inválido, expirado ou revogado                              | HTTP 401 ao pedir JSON.                                                                                            |

Ao terminar, revogue apenas o token criado para o roteiro. No Tinker, busque novamente a mesma conta e execute `$user->tokens()->whereKey(<ID do token>)->delete();`. Verifique no Postman que o token revogado recebe HTTP 401.

## Exportações CSV

Alguns campos podem receber um apóstrofo inicial para reduzir a interpretação de texto como fórmula em planilhas. O efeito pode variar conforme o aplicativo e a forma de importação ou regravação do arquivo.

## Testes automatizados

Com as dependências instaladas, habilite `pdo_sqlite` no PHP da CLI. A suíte usa SQLite em memória, sessões e cache em memória, arquivos de upload isolados e dados fictícios. Em um clone com configuração Laravel em cache, limpe a configuração local antes de testar.

```powershell
Push-Location src
php vendor/phpunit/phpunit/phpunit
Pop-Location

node --test .husky/format-staged.test.cjs
```

A suíte PHP cobre a autorização das exportações, o CSV, o cadastro, os limites de login, o logout, o formulário de contato, a foto de perfil e os dados demonstrativos. Os testes do hook usam repositórios temporários próprios. O roteiro do Postman serve para testes manuais e não é executado pela suíte.
