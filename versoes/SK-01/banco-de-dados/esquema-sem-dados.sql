-- Esquema derivado para publicacao: sem registros, comentarios originais ou contadores de dados.
-- Nao e o dump historico integral. Utilizar somente em banco descartavel.

CREATE TABLE `tbusuario` (
  `idUsuario` int(11) NOT NULL,
  `nomeUsuario` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

ALTER TABLE `tbusuario`
  ADD PRIMARY KEY (`idUsuario`);

ALTER TABLE `tbusuario`
  MODIFY `idUsuario` int(11) NOT NULL AUTO_INCREMENT;
