# Histórico e limitações

## Relação com o repositório existente

O marco público acessível é [77606b9f7b0eeebb97485e5ed1bd8a83c41eb5e5](https://github.com/FaeddaGabriel/Grupo-DS/commit/77606b9f7b0eeebb97485e5ed1bd8a83c41eb5e5), autoria e commit em 2025-09-03T19:01:36Z. Isso não prova a data original de criação nem a primeira publicação efetiva do projeto.

Na comparação consultada, main tem 98 commits, PW-manus 116 e PW-manus-visual-fix 100, totalizando 116 commits e 114 árvores distintas. SK-10, SK-17 e SK-19 já têm correspondências no núcleo público e não foram copiados novamente. O inventário registra as referências.

As 12 variantes incluídas não têm árvore equivalente no escopo comparado. Isso não comprova ineditismo absoluto nem anterioridade ao GitHub. Os números SK são identificadores, não datas. As classes B/E mantidas em ORIGEM.json significam anterioridade apenas provável/cronologia indeterminada; não há nova prova temporal independente.

O primeiro commit já apresenta CadastroModel/tbcadastro, NomeModel/tbusuario e ContatoModel/tbcontato. Portanto, nomes de tabelas isolados não demonstram uma versão pré-GitHub. A partir de estados de setembro há UsuarioModel/tbusuario; as variantes devem ser distinguidas pelo conjunto de código, rotas, views e schema, sem misturá-las.

## Testes anteriores

Nove estados receberam inspeção visual básica relatada pelo proprietário: SK-01, SK-04, SK-05, SK-07, SK-09, SK-12, SK-13, SK-14 e SK-18. SK-01 e SK-05 tiveram persistência parcial confirmada em bancos descartáveis; SK-05 tem problema de login e falha de rota. SK-13 respondeu a seis rotas, sem POST/persistência verificados por falta de schema próprio. Não há validação visual completa, JavaScript/CSS completos ou garantia de segurança.

SK-06 e SK-08 foram preservados por diferenças textual/backend, sem necessidade de novo visual. SK-11 falhou na preparação offline do Composer, código 100, com download tentado segundo relato; não há prova de corrupção nem associação demonstrada com RAR corrompido. SK-16 é um recorte incompleto registrado, não uma aplicação publicada aqui.

## Limitações desta cópia

- `.env` reais não estão presentes; `.env.example` é um modelo neutro, sem chaves ou credenciais. Deve ser configurado exclusivamente em ambiente de testes.
- SQL é derivado de dumps do próprio estado e contém só CREATE/ALTER TABLE. Registros e contadores foram removidos. Não foram criados schemas fictícios nem executadas migrations.
- Os hashes estáticos de fixtures foram substituídos por geração de hash de texto fictício. O middleware de SK-11 usa um endereço reservado em lugar do e-mail histórico. Essas adaptações não foram testadas funcionalmente.
- As 118 ocorrências de mídias locais foram restauradas por decisão do proprietário, com revisão de conteúdo/metadados e SHA-256 antes/depois. Fotos/logotipos não foram excluídos só pela origem na internet. Nenhuma restrição expressa foi identificada nos campos examinados; isso não cria licença global sobre material de terceiros. Compactados internos continuam fora e referências externas/ausentes não foram reconstruídas.
- Doze favicons originais têm zero bytes; foram preservados como placeholders, não imagens funcionais. olympic.jpg no SK-11 é WebP válido sob extensão .jpg e permanece inalterado. As amostras dos vídeos não equivalem a reprodução integral, mas a estrutura indica ausência de trilha de áudio.
- Restaurar arquivos não representa novo teste funcional das aplicações. As sanitizações anteriores permanecem, incluindo a condição de e-mail adaptada no SK-11.
- README-ORIGINAL.md, código não sanitizado e manifests/locks preservados nesta árvore mantêm os bytes conferidos na preparação. O manifesto detalhado de caminhos e hashes permanece no acervo privado.
- As pastas storage contêm apenas marcadores de diretórios, não sessões, logs ou views compiladas. bootstrap/cache não contém metadados gerados.
- Nenhuma dependência foi instalada ou projeto executado nesta preparação. Dependências históricas podem estar desatualizadas/vulneráveis; não há avaliação de vulnerabilidades completa nem garantia de reconstrução automática.

Uma branch órfã mantém esta coleção separada do código principal; ela não deve ser mesclada como atualização da aplicação. Novos commits de preservação devem usar a data real da operação, sem inventar uma história de desenvolvimento.
