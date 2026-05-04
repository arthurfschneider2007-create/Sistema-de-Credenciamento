-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Tempo de geração: 14/04/2026 às 02:39
-- Versão do servidor: 10.4.32-MariaDB
-- Versão do PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Banco de dados: `meu_projeto`
--

-- --------------------------------------------------------

--
-- Estrutura para tabela `empresas`
--

CREATE TABLE `empresas` (
  `ID` int(11) NOT NULL,
  `ANO` int(11) NOT NULL DEFAULT 2026,
  `NOME_FANTASIA` varchar(255) NOT NULL,
  `RAZAO_SOCIAL` varchar(255) NOT NULL,
  `CNPJ` varchar(14) DEFAULT NULL,
  `CRIADO_EM` timestamp NOT NULL DEFAULT current_timestamp(),
  `ATUALIZADO_EM` timestamp NULL DEFAULT NULL,
  `EXCLUIDO_EM` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `empresas`
--

INSERT INTO `empresas` (`ID`, `ANO`, `NOME_FANTASIA`, `RAZAO_SOCIAL`, `CNPJ`, `CRIADO_EM`, `ATUALIZADO_EM`, `EXCLUIDO_EM`) VALUES
(1, 2026, 'sindi acessórios', 'bijuterias', '936583394652', '2026-04-10 00:45:50', '2026-04-11 22:47:37', NULL),
(2, 2026, 'Nota 10', 'tudo por 10R$', '7476464846476', '2026-04-13 22:53:47', NULL, NULL),
(3, 2026, 'são João', 'Farmacia', '74448748383747', '2026-04-13 22:54:33', NULL, NULL);

-- --------------------------------------------------------

--
-- Estrutura para tabela `pessoas`
--

CREATE TABLE `pessoas` (
  `ID` int(11) NOT NULL,
  `EMPRESA_ID` int(11) NOT NULL,
  `NOME` varchar(255) NOT NULL,
  `INGRESSO_PERMANENTE` enum('S','N') NOT NULL DEFAULT 'N',
  `FOTO` varchar(255) DEFAULT NULL,
  `CPF` char(11) DEFAULT NULL,
  `DOCUMENTO` varchar(30) DEFAULT NULL,
  `TELEFONE` varchar(14) DEFAULT NULL,
  `CRIADO_EM` timestamp NOT NULL DEFAULT current_timestamp(),
  `ATUALIZADO_EM` timestamp NULL DEFAULT NULL,
  `EXCLUIDO_EM` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `pessoas`
--

INSERT INTO `pessoas` (`ID`, `EMPRESA_ID`, `NOME`, `INGRESSO_PERMANENTE`, `FOTO`, `CPF`, `DOCUMENTO`, `TELEFONE`, `CRIADO_EM`, `ATUALIZADO_EM`, `EXCLUIDO_EM`) VALUES
(1, 1, 'Gabi', 'S', NULL, '04589378', NULL, NULL, '2026-04-10 00:57:42', NULL, '2026-04-11 22:47:49'),
(2, 1, 'maria', 'N', NULL, '63476848374', NULL, NULL, '2026-04-11 22:55:45', '2026-04-11 22:58:54', NULL),
(3, 3, 'Joaquim', 'S', NULL, '4837785357', NULL, NULL, '2026-04-13 22:55:12', NULL, NULL),
(4, 2, 'rubia', 'S', NULL, '94845933', NULL, NULL, '2026-04-13 22:56:35', NULL, NULL);

-- --------------------------------------------------------

--
-- Estrutura para tabela `usuarios`
--

CREATE TABLE `usuarios` (
  `ID` int(11) NOT NULL,
  `EMAIL` varchar(250) NOT NULL,
  `NOME` varchar(250) NOT NULL,
  `SENHA` varchar(250) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `usuarios`
--

INSERT INTO `usuarios` (`ID`, `EMAIL`, `NOME`, `SENHA`) VALUES
(1, 'pablo@email.com', 'Pablo Ramon', 'e10adc3949ba59abbe56e057f20f883e'),
(2, 'maria@gmail.com', 'maria', '827ccb0eea8a706c4c34a16891f84e7b');

--
-- Índices para tabelas despejadas
--

--
-- Índices de tabela `empresas`
--
ALTER TABLE `empresas`
  ADD PRIMARY KEY (`ID`);

--
-- Índices de tabela `pessoas`
--
ALTER TABLE `pessoas`
  ADD PRIMARY KEY (`ID`),
  ADD KEY `EMPRESA_ID` (`EMPRESA_ID`);

--
-- Índices de tabela `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`ID`);

--
-- AUTO_INCREMENT para tabelas despejadas
--

--
-- AUTO_INCREMENT de tabela `empresas`
--
ALTER TABLE `empresas`
  MODIFY `ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de tabela `pessoas`
--
ALTER TABLE `pessoas`
  MODIFY `ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT de tabela `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Restrições para tabelas despejadas
--

--
-- Restrições para tabelas `pessoas`
--
ALTER TABLE `pessoas`
  ADD CONSTRAINT `pessoas_ibfk_1` FOREIGN KEY (`EMPRESA_ID`) REFERENCES `empresas` (`ID`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
