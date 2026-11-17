# SK-01 — NomeModel: gravação/leitura de usuários e home de basquete

**Origem preservada:** `BACKUP 3° Ano/3° Ano/PW/versões antigas Sports Kings/Sports Kings - Consulta e Insert Funcionando/laravel/aula`. Identificador do acervo: **SK-01**.

Inspeção visual básica relatada: interface reconhecível, com imagens ausentes. Nove GETs HTTP 200, cadastro POST 302 e tbusuario de 0 para 1 registro foram relatados na Fase 3; POST / retornou 405. Parcialmente funcional, sem validação completa de CSS/JavaScript.

**Relação com Git:** estado próximo em [`77606b9f7b0e`](https://github.com/FaeddaGabriel/Grupo-DS/commit/77606b9f7b0eeebb97485e5ed1bd8a83c41eb5e5), mas sem equivalência de árvore no núcleo comparado. A proximidade não demonstra ancestralidade.

**Integridade:** os arquivos copiados sem transformação foram conferidos por SHA-256; as adaptações abaixo pertencem apenas a esta cópia de publicação. Os originais privados não foram modificados. Os resultados de testes se referem às cópias anteriores no Sandbox, não a uma nova validação deste pacote.

## Adaptações da cópia

- `.env` histórico excluído; `.env.example` substituído por exemplo neutro, sem chave ou senha real.
- Hash de senha de fixture em `database/factories/UserFactory.php` substituído por bcrypt de um texto fictício; não é credencial de uso real.
- Dependências e conteúdo de caches/logs não incluídos; diretórios vazios necessários têm apenas marcadores `.gitignore`.
- README anterior preservado byte a byte como `README-ORIGINAL.md`.
- Dump original substituído por `banco-de-dados/esquema-sem-dados.sql`: somente CREATE/ALTER TABLE, sem registros, comentários originais ou contadores de dados. Não é o dump integral.

**Mídias originais restauradas:** 13 ocorrências deste estado, com nomes/caminhos e bytes originais; SHA-256 conferido antes e depois da cópia. Não se baixaram substitutos nem se converteram formatos. As imagens foram inspecionadas e os dois vídeos únicos amostrados; não foi identificado conteúdo privado ou restrição expressa nos campos examinados. Os ZIPs internos continuam fora. O favicon original tem zero bytes: foi preservado como placeholder vazio, não como imagem funcional.

**Cronologia:** data e posição histórica incertas. Não interpretar o número SK, nomes de pastas ou metadados de extração como datas comprovadas.

Não há vendor/node_modules. Dependências declaradas foram preservadas, mas não instaladas aqui. Não executar contra serviços reais. Nenhum conserto de bug histórico foi aplicado.

[Inventário geral](../../INVENTARIO.md) · [Limitações](../../HISTORICO-E-LIMITACOES.md) · [Avisos de terceiros](../../AVISOS-DE-TERCEIROS.md)
