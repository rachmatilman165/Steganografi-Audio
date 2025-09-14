-- phpMyAdmin SQL Dump
-- version 5.0.2
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Aug 31, 2023 at 05:41 AM
-- Server version: 10.4.11-MariaDB
-- PHP Version: 7.4.4

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `stego_audios`
--

-- --------------------------------------------------------

--
-- Table structure for table `akun`
--

CREATE TABLE `akun` (
  `id` int(50) NOT NULL,
  `nama` varchar(50) NOT NULL,
  `email` varchar(50) NOT NULL,
  `alamat` varchar(50) NOT NULL,
  `tgl_lahir` date NOT NULL,
  `no_hp` varchar(50) NOT NULL,
  `foto` varchar(25) NOT NULL,
  `username` varchar(50) NOT NULL,
  `pass` varchar(50) NOT NULL,
  `kode_akun` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `akun`
--

INSERT INTO `akun` (`id`, `nama`, `email`, `alamat`, `tgl_lahir`, `no_hp`, `foto`, `username`, `pass`, `kode_akun`) VALUES
(2, 'Randy marc', 'randymarc@gmail.com', 'jl. brawijaya no.8', '1996-07-13', '081535273537', 'marc.jpg', 'marcklok13', 'tes123', 0),
(4, 'yoga', 'yoga@gmail.com', 'jl.hos cokroaminoto no.34', '1997-07-28', '08953527352', 'yoga.jpg', 'yoga67', 'yoga123', 0),
(5, 'deni', 'deny18@gmail.com', 'jln.merg no.32', '1996-08-07', '08637353846', 'foto.jpeg', 'den65', 'den69', 0),
(8, 'audy redoy', 'audyreido@gmail.com', 'jl. kabupaten no 15', '1999-07-16', '089534635536', 'auds', 'auooo', '2ge63552', 0),
(9, 'yobi gecar', 'yobigecar@gmail.com', 'jln. buaya darat no.18', '2000-05-06', '089524162534', 'yobi.jpeg', 'yobi', 'dgwu53', 0),
(10, 'rendy marteen', 'rendymarteen@gmail.com', 'jln. ringroad no.16', '1996-07-28', '08953427352', 'rendy.jpg', 'rendy', 'rendy665', 0),
(11, 'doditers', 'dodit668@gmail.com', 'jln. ringroad barat no.69', '2001-06-09', '087153426342', 'doditt65.jpeg', 'dodit23', 'dodit665', 0),
(12, 'jackabally', 'jackabaly@gmail.com', 'jl. godean 1 no.69', '1996-09-19', '082546423436', 'jack20.jpeg', 'jack20', 'tes654j6', 0),
(13, 'adminn', 'admin@gmail.com', 'jln.ringroad utara', '2023-08-08', '08142624172', 'admin.jpg', 'admin', 'admin', 1),
(14, 'user', 'user@gmail.com', 'jln.ringroad selatan', '2023-08-09', '083152725275', 'user.jpg', 'user', 'user', 2),
(15, '', '', '', '0000-00-00', '', '', '', '', 2),
(16, 'uyee', 'uye@gmail.com', 'jln.selokan mataram', '0000-00-00', '087', 'mens-slicked-back-haircut', 'uye', '123', 2);

-- --------------------------------------------------------

--
-- Table structure for table `audio`
--

CREATE TABLE `audio` (
  `id` int(11) NOT NULL,
  `username` varchar(11) NOT NULL,
  `judul` varchar(50) NOT NULL,
  `album` varchar(50) NOT NULL,
  `jenis_audio` varchar(50) NOT NULL,
  `ency` varchar(50) NOT NULL,
  `tanggal_daftar` varchar(50) NOT NULL,
  `kdm` varchar(50) NOT NULL,
  `serial_number` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `audio`
--

INSERT INTO `audio` (`id`, `username`, `judul`, `album`, `jenis_audio`, `ency`, `tanggal_daftar`, `kdm`, `serial_number`) VALUES
(101, '÷', '', '', '%Š?Tj?', 'ŇFN)', '', 'y9zwE', 'ReqsiUQoh7'),
(102, '÷', '', '', '%Š?Tj?', '??K', '', 'XpocF', 'fKCBj61Pd9'),
(103, '÷', '', '', '%Š?Tj?', '???', '', 'dIwvt', 'TbCS8yl2Qz'),
(104, '÷', '', '', '%Š?Tj?', 'M2?(', '', '8dk9R', 'B15wR20qtj'),
(105, '÷', '', '', '%Š?Tj?', 'Iڈ?`', '', 'VGygh', 'Ko3rkgVZ5M'),
(106, '÷', '', '', '%Š?Tj?', '??E??', '', 'dCy9w', 'LNzrA8WVtl'),
(107, '÷', '', '', '%Š?Tj?', '7???', '', 'XJiEk', 'cte8pyzfXv'),
(108, '÷', '', '', '%Š?Tj?', '??}?', '', '7n4go', 'CXwsglomTq'),
(109, '÷', '', '', '%Š?Tj?', '???3', '', '5NzeT', 'siR4IuG3pS'),
(110, '÷', '', '', '%Š?Tj?', '?S??.', '', 'x3CGP', '8m7zZWnOSH'),
(111, '÷', '', '', '%Š?Tj?', 'x?/u?', '', 'pqnUY', 'UYOyIXtlQN'),
(112, '÷', '', '', '%Š?Tj?', '??\Z*j', '', 'zAWje', 'xaO8RMVk7j'),
(113, '÷', '', '', '%Š?Tj?', '????', '', 'ZtNOW', 'VITvEjnrQF'),
(114, '÷', '', '', '%Š?Tj?', '?\n?S?', '', 'Mos5A', 'QEbnxHkfO1'),
(115, '÷', '', '', '%Š?Tj?', 't?|??', '', 'rZnCw', 'cnRg40ldeu'),
(116, '÷', '', '', '%Š?Tj?', ']??6\Z', '', 'cyr4h', 'aeQid1l3GX'),
(117, '÷', '', '', '%Š?Tj?', '???7', '', 'EY8bA', 'EAJtCDZ8h2'),
(118, '÷', '', '', '%Š?Tj?', '? 9', '', 'pLqiQ', 'h5lvaN7p1U'),
(119, '÷', '', '', '%Š?Tj?', '?k??', '', 'xmT84', 'qhUImvfLiH'),
(120, '÷', '', '', '%Š?Tj?', '??y5?', '', 'L6c41', 'v45IeQbg2m'),
(121, '÷', '', '', '%Š?Tj?', '\Z?*?', '', 'z2BuF', 'tNEI9jgA3M'),
(122, '÷', '', '', '%Š?Tj?', 'x_??S', '', 'j5lFM', '0vprzEtdkN'),
(123, '÷', '', '', '%Š?Tj?', 'Z?e;', '', 'sLwSI', 'gD158naENy'),
(124, '÷', '', '', '%Š?Tj?', '?	?G}', '', '3wkpe', 'fOGLasZjFl'),
(125, '÷', '\Zչ?Ae??_Z<', 'ߵ', '%š?', '0???', '2023-08-17', 'F8ZPl', 'wdspGxkgeU');

-- --------------------------------------------------------

--
-- Table structure for table `detail_audio`
--

CREATE TABLE `detail_audio` (
  `id` int(11) NOT NULL,
  `serial_number` varchar(50) NOT NULL,
  `pencipta` varchar(50) NOT NULL,
  `tahun` varchar(11) NOT NULL,
  `lokasi` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `detail_audio`
--

INSERT INTO `detail_audio` (`id`, `serial_number`, `pencipta`, `tahun`, `lokasi`) VALUES
(9, 'wwdew54', 'gomen', '2022', 'yogyakarta'),
(10, 'ndguw72', 'the grande', '2023', 'US'),
(11, 'jgfgy76', 'yoga', '2023', 'bekasi'),
(12, '?<??D?', '\Z_?', '??f?', 'M?~?{hd??'),
(13, '???????', 'LP?', '??I?', 'ƂB<>?'),
(14, '3?', '4ߌn+', 'JwQ?', 'Z??خ'),
(15, '??w?', 'L??', 'ƏS', '?O?\rG?v????eS?'),
(16, '?q??`?', 'ZU???', '?\0]', '?L?J'),
(17, '???p?\0', '?A?H', '?&?', '???yW'),
(18, 'ܑ?? ?', 'T?F', '?V', '?zӡ??a'),
(19, '', '??]?', '', ''),
(20, 'oozkt', 'pmocl', '023:', 'hmehc'),
(21, 'ozzhe', '{mocle', '0202', 'wv{'),
(22, 'ooooqj', '?d?jq`', '023:', 'hiqhaqa'),
(23, 'folfo', 'u?d?`', '0202', 'qolfhql'),
(24, '', 'ü?', 'Z??H', '߰?'),
(25, '', 'á?', 'ҡ?J|', 'P??F?'),
(26, 'asxadw32', '۷', 'Z??H', 'ٿ?A+??_+Z#?'),
(27, 'mxiv237', 'Ţ?X', 'Z??I', 'Ѧ?Af'),
(28, 'mcxegfh', '۷', 'Z??A', 'Ѽ?Aa?'),
(29, 'asdsas', 'ѳ?', '	Գ', 'Ѷ?'),
(30, 'asdsadas', 'Ѷ?', '	ԡ', 'Ѷ?'),
(31, 'sdsad', '	ö?', 'Ѷ?', '	ö?'),
(32, 'dsdsds', '׷', 'ѳ', '	ö?'),
(33, 'wede', '	ۧ', 'Z??I', 'ߵ\Z?'),
(34, 'wedwe', 'ն?', '\rǶ?', 'ն?'),
(35, '', '', '', ''),
(36, 'xnsafs', '', '', ''),
(37, 'axxx', '	ѳ', '	ѳ', '	ѳ'),
(38, 'mmabs', 'Զ', 'ö', 'ԡ'),
(39, 'asaa', '', '', ''),
(40, 'sdcs', '', '', ''),
(41, 'sss', '', '', ''),
(42, '28326', '	ۧ', 'Z??I', 'ߵ	?'),
(43, '', '?', '?', '?'),
(44, 'VYG2lefwhs', '	ó?', '	ó', '	á'),
(45, 'tGns2jAk4C', 'ѳ', '	ó', '	ó'),
(46, 'hF9z5G78Nf', 'ö?', 'ԡ?', 'ԡ?'),
(47, '6uk3oitp5A', 'ѡ', '	ó', '	ó'),
(48, 'se56BGTdNa', '	ѳ', 'á', 'Զ'),
(49, '5nCwd1BIN8', '	ѳ', 'á', 'Զ'),
(50, 'ZnwfsRYSN8', '֥?', 'Z??I', '	ö?'),
(51, '3Pr1pRbtYw', '	ۧ', 'Z??@', 'ߵ	?'),
(52, 'KEz2lO1S3n', 'ǥ', 'ǥ', '\rá'),
(53, 'oukcHg2yXW', '	ѳ', '?', '	ѳ'),
(54, 'iJm9SBNv5G', '9????', 'a???', '9????'),
(55, 'eZlbVNkr8o', '\Z߿?', 'Z??C', 'ߵ	?Kj??_'),
(56, 'FcyGkR0mPl', 'ա', 'Z??I', 'ߵ\Z?'),
(57, 'GyoxNhcITn', '', '', ''),
(58, 'FO8PiMt7TD', '', '', ''),
(59, 'AV9mnTHhba', '', '', ''),
(60, 'THBuCGeLvf', '', '', ''),
(61, 'j5yYVZ9G37', '', '', ''),
(62, '5x2CBL8zG7', '', '', ''),
(63, 'PQHsv0jMVt', '', '', ''),
(64, 'zLj19PEhBv', '', '', ''),
(65, 'udVt9c1yWe', '', '', ''),
(66, 'uUxJTIMegA', '', '', ''),
(67, 'asUSTRKyb1', '', '', ''),
(68, '5v2SJ4u0mn', 'ӱ', 'Z??I', 'Ѧ?Af'),
(69, 'ToG6BbLjtx', 'ӱ', 'Z??B', 'ߵ\Z?'),
(70, 'rSMujgxO5a', 'ߵ', 'Z??I', 'ߵ	?'),
(71, 'hyrIlaj3Ds', '', '', ''),
(72, '813Pub4XZI', '', '', ''),
(73, 'B1OTKPr2lv', '', '', ''),
(74, 'KJtTn2WsOw', '', '', ''),
(75, 'CVf3lrJIO4', '', '', ''),
(76, 'PIWxiUpz1F', '', '', ''),
(77, 'AVURLd8C1X', '	?', '	?', '	?'),
(78, 'ivWFBH3ykZ', '', '', ''),
(79, 'ReqsiUQoh7', '', '', ''),
(80, 'fKCBj61Pd9', '', '', ''),
(81, 'TbCS8yl2Qz', '', '', ''),
(82, 'B15wR20qtj', '', '', ''),
(83, 'Ko3rkgVZ5M', '', '', ''),
(84, 'LNzrA8WVtl', '', '', ''),
(85, 'cte8pyzfXv', '', '', ''),
(86, 'CXwsglomTq', '', '', ''),
(87, 'siR4IuG3pS', '', '', ''),
(88, '8m7zZWnOSH', '', '', ''),
(89, 'UYOyIXtlQN', '', '', ''),
(90, 'xaO8RMVk7j', '', '', ''),
(91, 'VITvEjnrQF', '', '', ''),
(92, 'QEbnxHkfO1', '', '', ''),
(93, 'cnRg40ldeu', '', '', ''),
(94, 'aeQid1l3GX', '', '', ''),
(95, 'EAJtCDZ8h2', '', '', ''),
(96, 'h5lvaN7p1U', '', '', ''),
(97, 'qhUImvfLiH', '', '', ''),
(98, 'v45IeQbg2m', '', '', ''),
(99, 'tNEI9jgA3M', '', '', ''),
(100, '0vprzEtdkN', '', '', ''),
(101, 'gD158naENy', '', '', ''),
(102, 'fOGLasZjFl', '', '', ''),
(103, 'wdspGxkgeU', '\Z߿?', 'Z??@', 'ߵ	?');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `akun`
--
ALTER TABLE `akun`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `audio`
--
ALTER TABLE `audio`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `detail_audio`
--
ALTER TABLE `detail_audio`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `akun`
--
ALTER TABLE `akun`
  MODIFY `id` int(50) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `audio`
--
ALTER TABLE `audio`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=126;

--
-- AUTO_INCREMENT for table `detail_audio`
--
ALTER TABLE `detail_audio`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=104;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
