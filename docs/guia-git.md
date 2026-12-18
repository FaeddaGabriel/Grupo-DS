# Guia de Git para as aulas

## Identidade e inspeção

Em computadores compartilhados, execute os comandos dentro do clone e prefira o escopo local. O escopo `--global` altera o padrão de todos os repositórios da conta do Windows. Substitua os exemplos por sua identidade de commit.

```bash
git config --local user.name "Seu nome"
git config --local user.email "seu-email@example.test"
git status
git diff
git diff --staged
git log --oneline
```

- `git init` inicia um repositório local. Para uma cópia do SportsKing, use `git clone <url>`.
- `git show <commit>` mostra os detalhes de uma revisão. `git blame -- <arquivo>` mostra o último commit que alterou cada linha.
- `git add -- <arquivo>` seleciona um arquivo para o próximo commit. `git add -p -- <arquivo>` seleciona trechos. Revise `git diff --staged` antes de `git commit -m "Mensagem"`.

O pre-commit formata apenas as versões selecionadas de arquivos elegíveis em `src/`. Ele grava a versão formatada no índice e preserva os arquivos locais, inclusive quando o staging é parcial. Por isso, a formatação pode aparecer no diff local depois do commit. Revise `git diff` antes de adicionar ou descartar o que restou. Se o hook falhar, corrija o arquivo, selecione a correção e tente novamente.

## Branches e remotos

- `git branch -a` lista branches. `git switch -c <nome>` cria uma branch e passa a trabalhar nela. `git switch <nome>` troca para uma já existente.
- `git remote -v` mostra os remotos. `git fetch origin` busca referências remotas sem modificar os arquivos da branch atual.
- `git pull --ff-only` atualiza a branch local se for possível avançar em linha direta. Se houver divergência, revise o histórico antes de integrar mudanças.
- `git merge <branch>` integra uma branch à branch atual. Confirme em qual está antes de executar. `git push -u origin <sua-branch>` envia somente a branch indicada.
- `git remote add`, `git remote remove` e `git remote set-url` alteram a configuração local do remoto. Confira a URL antes de enviar commits.

## Corrigir, guardar e descartar

| Comando                                 | Efeito                                                                                                                                     |
| --------------------------------------- | ------------------------------------------------------------------------------------------------------------------------------------------ |
| `git restore --staged -- <arquivo>`     | Retira o arquivo do próximo commit e mantém as alterações locais.                                                                          |
| `git stash push -u` / `git stash apply` | Guarda mudanças locais, incluindo arquivos ainda não rastreados, e permite reaplicá-las. Revise os conflitos antes de descartar o stash.   |
| `git revert <commit>`                   | Registra um novo commit que desfaz alterações de um commit anterior.                                                                       |
| `git mv <origem> <destino>`             | Move o arquivo e seleciona a mudança.                                                                                                      |
| `git rm -- <arquivo>`                   | Remove o arquivo local e seleciona a exclusão.                                                                                             |
| `git restore --worktree -- <arquivo>`   | **Descarta alterações locais** do arquivo e repõe a versão que está no índice. Revise `git diff` primeiro.                                 |
| `git reset --hard <commit>`             | **Descarta alterações rastreadas** em staging e na árvore de trabalho, além de reposicionar a branch. Reserve para situações excepcionais. |
| `git branch -d <branch>`                | Exclui a branch local se o Git verificar que foi integrada. Excluir no remoto afeta a equipe e requer coordenação.                         |
