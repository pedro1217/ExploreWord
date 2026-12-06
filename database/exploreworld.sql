-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Tempo de geração: 06/12/2026 às 18:34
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
-- Banco de dados: `exploreworld`
--

-- --------------------------------------------------------

--
-- Estrutura para tabela `destinos`
--

CREATE TABLE `destinos` (
  `id` int(11) NOT NULL,
  `nome` varchar(150) NOT NULL,
  `estado` varchar(100) NOT NULL,
  `descricao` text DEFAULT NULL,
  `imagem` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Despejando dados para a tabela `destinos`
--

INSERT INTO `destinos` (`id`, `nome`, `estado`, `descricao`, `imagem`) VALUES
(1, 'Rio de Janeiro', 'RJ', 'Destino conhecido pelas praias e pontos turísticos.', 'rio.jpg'),
(2, 'Gramado', 'RS', 'Cidade turística famosa pelo clima e arquitetura.', 'gramado.jpg'),
(3, 'Porto Seguro', 'BA', 'Destino com praias e atrações culturais.', 'porto-seguro.jpg'),
(4, 'Maceió', 'Alagoas', 'Destino famoso pelas praias e piscinas naturais.', NULL),
(5, 'Campos do Jordão', 'São Paulo', 'Cidade turística conhecida pelo clima de montanha.', NULL),
(6, 'Paris', 'França', 'Capital francesa conhecida pela Torre Eiffel e pelo Museu do Louvre.', NULL);

-- --------------------------------------------------------

--
-- Estrutura para tabela `hoteis`
--

CREATE TABLE `hoteis` (
  `id` int(11) NOT NULL,
  `destino_id` int(11) NOT NULL,
  `nome` varchar(150) NOT NULL,
  `descricao` text DEFAULT NULL,
  `endereco` varchar(255) DEFAULT NULL,
  `imagem` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Despejando dados para a tabela `hoteis`
--

INSERT INTO `hoteis` (`id`, `destino_id`, `nome`, `descricao`, `endereco`, `imagem`) VALUES
(1, 1, 'Copacabana Palace, A Belmond Hotel', 'Hotel de luxo à beira da Praia de Copacabana, com acomodações sofisticadas, piscina e serviços exclusivos.', 'Rio de Janeiro - RJ', 'hotel-paraiso.jpg'),
(2, 2, 'Casa da Montanha', 'Hotel charmoso no centro de Gramado, com ambiente acolhedor, estrutura de lazer e conforto na Serra Gaúcha.', 'Gramado - RS', 'hotel-montanhas.jpg'),
(3, 3, 'Best Western Shalimar Praia Hotel', 'Hotel em Porto Seguro, com piscina, áreas de lazer e localização próxima à praia.', 'Porto Seguro - BA', 'resort-sol.jpg'),
(4, 4, 'Hotel maceió mar resort', 'Hotel próximo à praia, com piscina e quartos confortáveis.', 'Maceió - Alagoas', NULL),
(5, 5, 'Hotel Serra da Estrela', 'Hospedagem aconchegante nas montanhas, ideal para aproveitar o clima da serra.', 'Campos do Jordão - São Paulo', NULL),
(6, 6, 'Hotel Le Bristol Paris', 'Hotel com estilo clássico francês, próximo a atrações turísticas.', 'Paris - França', NULL);

-- --------------------------------------------------------

--
-- Estrutura para tabela `itens_reserva`
--

CREATE TABLE `itens_reserva` (
  `id` int(11) NOT NULL,
  `reserva_id` int(11) NOT NULL,
  `quarto_id` int(11) DEFAULT NULL,
  `pacote_id` int(11) DEFAULT NULL,
  `quantidade` int(11) NOT NULL DEFAULT 1,
  `preco_unitario` decimal(10,2) NOT NULL
) ;

-- --------------------------------------------------------

--
-- Estrutura para tabela `pacotes`
--

CREATE TABLE `pacotes` (
  `id` int(11) NOT NULL,
  `destino_id` int(11) NOT NULL,
  `titulo` varchar(150) NOT NULL,
  `descricao` text DEFAULT NULL,
  `duracao_dias` int(11) NOT NULL,
  `preco_pessoa` decimal(10,2) NOT NULL,
  `imagem` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Despejando dados para a tabela `pacotes`
--

INSERT INTO `pacotes` (`id`, `destino_id`, `titulo`, `descricao`, `duracao_dias`, `preco_pessoa`, `imagem`) VALUES
(1, 1, 'Pacote Rio de Janeiro', 'Hospedagem e passeio turístico.', 4, 1200.00, 'pacote-rio.jpg'),
(2, 2, 'Pacote Gramado', 'Hospedagem e passeio pela cidade.', 3, 950.00, 'pacote-gramado.jpg'),
(3, 3, 'Pacote Porto Seguro', 'Hospedagem e atividades turísticas.', 5, 1500.00, 'pacote-porto.jpg'),
(4, 4, 'Maceió', 'Hospedagem. Destino famoso pelas praias e piscinas naturais.', 4, 3500.00, 'https://th.bing.com/th/id/R.6100de16c97e69cb3e07ceeea98a33d5?rik=umEU3xW7sCaR5g&pid=ImgRaw&r=0'),
(5, 5, 'Campos do Jordão', 'Hospedagem. Cidade turística conhecida pelo clima de montanha.', 6, 3200.00, 'https://uploads.grupodicas.com/2024/03/campos-do-jordao-panoramica-640x400.jpg'),
(6, 6, 'Paris', 'Hospedagem. Capital francesa conhecida pela Torre Eiffel e pelo Museu do Louvre.', 7, 5200.00, 'https://images.squarespace-cdn.com/content/v1/55f0284be4b031210ec90d65/1468628873300-Y6SGW4XF58VQ5840IOXY/AdobeStock_76769464+-+Paris+Skyline.jpeg');

-- --------------------------------------------------------

--
-- Estrutura para tabela `quartos`
--

CREATE TABLE `quartos` (
  `id` int(11) NOT NULL,
  `hotel_id` int(11) NOT NULL,
  `nome` varchar(100) NOT NULL,
  `capacidade` int(11) NOT NULL,
  `preco_diaria` decimal(10,2) NOT NULL,
  `quantidade` int(11) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Despejando dados para a tabela `quartos`
--

INSERT INTO `quartos` (`id`, `hotel_id`, `nome`, `capacidade`, `preco_diaria`, `quantidade`) VALUES
(1, 1, 'Quarto Standard', 2, 2500.00, 5),
(2, 2, 'Quarto Casal', 2, 950.00, 4),
(3, 3, 'Suíte Família', 4, 650.00, 3),
(4, 4, 'Quarto Standard', 2, 380.00, 5),
(5, 5, 'Quarto Casal', 2, 450.00, 4),
(6, 6, 'Suíte Família', 4, 750.00, 3);

-- --------------------------------------------------------

--
-- Estrutura para tabela `reservas`
--

CREATE TABLE `reservas` (
  `id` int(11) NOT NULL,
  `usuario_id` int(11) NOT NULL,
  `data_reserva` timestamp NOT NULL DEFAULT current_timestamp(),
  `data_entrada` date NOT NULL,
  `data_saida` date NOT NULL,
  `quantidade_pessoas` int(11) NOT NULL,
  `valor_total` decimal(10,2) NOT NULL,
  `status` enum('pendente','confirmada','cancelada') NOT NULL DEFAULT 'pendente'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estrutura para tabela `usuarios`
--

CREATE TABLE `usuarios` (
  `id` int(11) NOT NULL,
  `nome` varchar(150) NOT NULL,
  `email` varchar(150) NOT NULL,
  `senha` varchar(255) NOT NULL,
  `tipo` enum('cliente','admin') NOT NULL DEFAULT 'cliente',
  `criado_em` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Despejando dados para a tabela `usuarios`
--

INSERT INTO `usuarios` (`id`, `nome`, `email`, `senha`, `tipo`, `criado_em`) VALUES
(1, 'Pedro Henrique', 'phcoutinho2021@gmail.com', '$2y$10$UCYnGwGQvH78AkrC/RUMU.0ymlSxxVGkr53NvqD6ZkOl.mVdZ/TFu', 'cliente', '2026-11-18 17:16:36'),
(2, 'Adriana', 'Dryka2026@gmai.com', '$2y$10$qvNOTyML4SMJmn1SKa895evCZm7d2JWFlwynmiyHZ3skjNQlDEhae', 'cliente', '2026-12-06 16:59:34');

--
-- Índices para tabelas despejadas
--

--
-- Índices de tabela `destinos`
--
ALTER TABLE `destinos`
  ADD PRIMARY KEY (`id`);

--
-- Índices de tabela `hoteis`
--
ALTER TABLE `hoteis`
  ADD PRIMARY KEY (`id`),
  ADD KEY `destino_id` (`destino_id`);

--
-- Índices de tabela `itens_reserva`
--
ALTER TABLE `itens_reserva`
  ADD PRIMARY KEY (`id`),
  ADD KEY `reserva_id` (`reserva_id`),
  ADD KEY `quarto_id` (`quarto_id`),
  ADD KEY `pacote_id` (`pacote_id`);

--
-- Índices de tabela `pacotes`
--
ALTER TABLE `pacotes`
  ADD PRIMARY KEY (`id`),
  ADD KEY `destino_id` (`destino_id`);

--
-- Índices de tabela `quartos`
--
ALTER TABLE `quartos`
  ADD PRIMARY KEY (`id`),
  ADD KEY `hotel_id` (`hotel_id`);

--
-- Índices de tabela `reservas`
--
ALTER TABLE `reservas`
  ADD PRIMARY KEY (`id`),
  ADD KEY `usuario_id` (`usuario_id`);

--
-- Índices de tabela `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT para tabelas despejadas
--

--
-- AUTO_INCREMENT de tabela `destinos`
--
ALTER TABLE `destinos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT de tabela `hoteis`
--
ALTER TABLE `hoteis`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT de tabela `itens_reserva`
--
ALTER TABLE `itens_reserva`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de tabela `pacotes`
--
ALTER TABLE `pacotes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT de tabela `quartos`
--
ALTER TABLE `quartos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT de tabela `reservas`
--
ALTER TABLE `reservas`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT de tabela `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Restrições para tabelas despejadas
--

--
-- Restrições para tabelas `hoteis`
--
ALTER TABLE `hoteis`
  ADD CONSTRAINT `hoteis_ibfk_1` FOREIGN KEY (`destino_id`) REFERENCES `destinos` (`id`);

--
-- Restrições para tabelas `itens_reserva`
--
ALTER TABLE `itens_reserva`
  ADD CONSTRAINT `itens_reserva_ibfk_1` FOREIGN KEY (`reserva_id`) REFERENCES `reservas` (`id`),
  ADD CONSTRAINT `itens_reserva_ibfk_2` FOREIGN KEY (`quarto_id`) REFERENCES `quartos` (`id`),
  ADD CONSTRAINT `itens_reserva_ibfk_3` FOREIGN KEY (`pacote_id`) REFERENCES `pacotes` (`id`);

--
-- Restrições para tabelas `pacotes`
--
ALTER TABLE `pacotes`
  ADD CONSTRAINT `pacotes_ibfk_1` FOREIGN KEY (`destino_id`) REFERENCES `destinos` (`id`);

--
-- Restrições para tabelas `quartos`
--
ALTER TABLE `quartos`
  ADD CONSTRAINT `quartos_ibfk_1` FOREIGN KEY (`hotel_id`) REFERENCES `hoteis` (`id`);

--
-- Restrições para tabelas `reservas`
--
ALTER TABLE `reservas`
  ADD CONSTRAINT `reservas_ibfk_1` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
