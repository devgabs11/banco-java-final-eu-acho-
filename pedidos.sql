-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Tempo de geração: 30/09/2025 às 22:11
-- Versão do servidor: 10.4.28-MariaDB
-- Versão do PHP: 8.2.4

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Banco de dados: `desenvolvimento`
--

-- --------------------------------------------------------

--
-- Estrutura para tabela `pedidos`
--

CREATE TABLE `pedidos` (
  `id` int(11) NOT NULL,
  `id_cliente` int(11) NOT NULL,
  `data_pedido` date NOT NULL,
  `data_entrega` date NOT NULL,
  `total` float NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Despejando dados para a tabela `pedidos`
--

INSERT INTO `pedidos` (`id`, `id_cliente`, `data_pedido`, `data_entrega`, `total`) VALUES
(1, 12, '2025-07-15', '2025-07-20', 150),
(2, 8, '2025-07-16', '2025-07-21', 75.5),
(3, 15, '2025-07-18', '2025-07-25', 280),
(4, 4, '2025-07-20', '2025-07-24', 90.25),
(5, 12, '2025-07-21', '2025-07-26', 180),
(6, 20, '2025-07-22', '2025-07-25', 45),
(7, 8, '2025-07-25', '2025-07-30', 225),
(8, 1, '2025-08-01', '2025-08-05', 112.7),
(9, 9, '2025-08-02', '2025-08-10', 375.5),
(10, 18, '2025-08-03', '2025-08-07', 84),
(11, 4, '2025-08-05', '2025-08-09', 135),
(12, 12, '2025-08-06', '2025-08-11', 60),
(13, 3, '2025-08-10', '2025-08-18', 420),
(14, 11, '2025-08-11', '2025-08-15', 165),
(15, 8, '2025-08-12', '2025-08-16', 105.5),
(16, 7, '2025-08-15', '2025-08-22', 270),
(17, 19, '2025-08-18', '2025-08-21', 82.5),
(18, 2, '2025-08-20', '2025-08-28', 330),
(19, 14, '2025-08-21', '2025-08-26', 195),
(20, 6, '2025-08-22', '2025-08-25', 67.5),
(21, 5, '2025-09-29', '2025-09-10', 1942),
(22, 9, '2025-09-30', '2025-10-01', 1065.6);

--
-- Índices para tabelas despejadas
--

--
-- Índices de tabela `pedidos`
--
ALTER TABLE `pedidos`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT para tabelas despejadas
--

--
-- AUTO_INCREMENT de tabela `pedidos`
--
ALTER TABLE `pedidos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
