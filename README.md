# SportsKing

SportsKing é uma vitrine demonstrativa de artigos esportivos com painel administrativo. O projeto foi desenvolvido em equipe em 2025, no curso técnico de Desenvolvimento de Sistemas da ETEC. O [checklist da equipe](https://github.com/FaeddaGabriel/Grupo-DS/issues/1) registra a divisão das tarefas e as evoluções planejadas.

## Funcionalidades

- Vitrine com produtos ilustrativos, cadastro, login e formulário de contato.
- Perfil com envio de foto e API de perfil autenticada pelo Laravel Sanctum.
- Painel administrativo com indicadores, gráficos e consultas de usuários e contatos.
- Exportação administrativa de usuários e contatos em PDF e CSV.

A vitrine usa conteúdo estático. CRUD de produtos, carrinho, pedidos, estoque e pagamentos ficaram fora da implementação. O projeto é acadêmico e não está preparado para produção. Há dependências com avisos de segurança conhecidos. Antes de expor uma instância, revise as dependências, a configuração e os controles de segurança.

## Tecnologias e estrutura

| Local                                 | Conteúdo                                                        |
| ------------------------------------- | --------------------------------------------------------------- |
| `src/routes/`, `src/app/`             | Rotas web e API, controllers, middleware e models do Laravel 10 |
| `src/resources/views/`, `src/public/` | Interfaces Blade, CSS, mídia e gráficos com ECharts             |
| `src/database/`                       | Migrations para MySQL/MariaDB e seeders para dados fictícios    |
| `src/tests/`, `.husky/`               | Testes PHPUnit, hook Git e testes do hook                       |
| `package.json`, `src/vite.config.js`  | Ferramentas JavaScript, incluindo Vite, Prettier e Husky        |

## Guias da equipe

- [Instalação e configuração no Windows/XAMPP](docs/instalacao-e-configuracao.md)
- [Guia de Git para as aulas](docs/guia-git.md)
- [Testes da API com Postman e testes automatizados](docs/testes-api.md)
