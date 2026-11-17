-- Esquema derivado para publicacao: sem registros, comentarios originais ou contadores de dados.
-- Nao e o dump historico integral. Utilizar somente em banco descartavel.

CREATE TABLE `tbcadastro` (
  `idLogin` int(11) NOT NULL,
  `NomeCadastro` varchar(100) DEFAULT NULL,
  `emailCadastro` varchar(100) DEFAULT NULL,
  `senhaCadastro` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE `tbcontato` (
  `idContato` int(11) NOT NULL,
  `nome` varchar(100) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `mensagem` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE `tblogin` (
  `idLogin` int(11) NOT NULL,
  `emailLogin` varchar(100) DEFAULT NULL,
  `senhaLogin` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE `tbusuario` (
  `idUsuario` int(11) NOT NULL,
  `nomeUsuario` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

ALTER TABLE `tbcadastro`
  ADD PRIMARY KEY (`idLogin`);

ALTER TABLE `tbcontato`
  ADD PRIMARY KEY (`idContato`);

ALTER TABLE `tblogin`
  ADD PRIMARY KEY (`idLogin`);

ALTER TABLE `tbusuario`
  ADD PRIMARY KEY (`idUsuario`);

ALTER TABLE `tbcadastro`
  MODIFY `idLogin` int(11) NOT NULL AUTO_INCREMENT;

ALTER TABLE `tbcontato`
  MODIFY `idContato` int(11) NOT NULL AUTO_INCREMENT;

ALTER TABLE `tblogin`
  MODIFY `idLogin` int(11) NOT NULL AUTO_INCREMENT;

ALTER TABLE `tbusuario`
  MODIFY `idUsuario` int(11) NOT NULL AUTO_INCREMENT;
