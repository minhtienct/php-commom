-- phpMyAdmin SQL Dump
-- version 5.1.1
-- https://www.phpmyadmin.net/
--
-- Máy chủ: 127.0.0.1
-- Thời gian đã tạo: Th10 05, 2025 lúc 08:41 AM
-- Phiên bản máy phục vụ: 10.4.22-MariaDB
-- Phiên bản PHP: 7.3.33

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Cơ sở dữ liệu: `simpleave`
--

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `admin`
--

CREATE TABLE `admin` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Đang đổ dữ liệu cho bảng `admin`
--

INSERT INTO `admin` (`id`, `name`, `email`, `password`) VALUES
(1, 'admin', 'admin@gmail.com', 'D00F5D5217896FB7FD601412CB890830');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `leaves`
--

CREATE TABLE `leaves` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `department` varchar(255) NOT NULL,
  `leavedate` date NOT NULL,
  `leavereason` varchar(255) NOT NULL,
  `status` int(1) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Đang đổ dữ liệu cho bảng `leaves`
--

INSERT INTO `leaves` (`id`, `name`, `email`, `department`, `leavedate`, `leavereason`, `status`) VALUES
(1, 'Liam', 'liam@gmail.com', 'Development', '2020-04-09', '<p>none</p>\n', 1),
(2, 'Liam', 'liam@gmail.com', 'Development', '2021-05-10', '<p>This is a demo reason for leave application</p>\r\n', 1),
(3, 'Liam', 'liam@gmail.com', 'Development', '2021-05-30', '<p>demo demo</p>\r\n', 1),
(4, 'Liam', 'liam@gmail.com', 'Development', '2021-07-05', '<p>Excessive job related stress!</p>\r\n', 1),
(5, 'Morgan Kuhn', 'morgan@gmail.com', 'Test Team', '2021-07-06', '<p>Serious health condition</p>\r\n', 1),
(6, 'Ashley', 'ashley@gmail.com', 'Customer Support', '2021-07-04', '<p>Dentist&rsquo;s appointment</p>\r\n', 1),
(7, 'Patricia S Caldwell', 'caldwell@gmail.com', 'Marketing', '2021-07-07', '<p>Suffered from an accident.</p>\r\n', 1),
(8, 'Mark Lail', 'mark@gmail.com', 'Customer Support', '2021-07-04', '<p>To attend my friend&#39;s funeral</p>\r\n', 1),
(9, 'Cory B Puente', 'cory@gmail.com', 'UX', '2021-07-03', '<p>Not feeling well, need to quarantine myself!</p>\r\n', 0),
(10, 'liam', 'liam@gmail.com', 'Development', '2025-11-05', '<p>Reason For Leave 01</p>\r\n', 0),
(13, 'Liam', 'liam@gmail.com', 'HR', '2025-11-05', '<p>Reason For Leave 05</p>\r\n', 0),
(14, 'Liam', 'liam@gmail.com', 'Marketing', '2025-11-09', '<p>CMTIEN comment</p>\r\n', 0),
(15, 'Liam', 'liam@gmail.com', 'Marketing', '2025-11-09', '<p>CMTIEN comment</p>\r\n', 0),
(16, 'Liam', 'liam@gmail.com', 'UX', '2025-11-05', '<p>Reason For Leave</p>\r\n', 0);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `department` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(333) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Đang đổ dữ liệu cho bảng `users`
--

INSERT INTO `users` (`id`, `name`, `department`, `email`, `password`) VALUES
(1, 'Liam', 'Development', 'liam@gmail.com', '5f4dcc3b5aa765d61d8327deb882cf99'),
(2, 'Will Williams', 'UX', 'williams@gmail.com', '5f4dcc3b5aa765d61d8327deb882cf99'),
(3, 'Morgan Kuhn', 'Test Team', 'morgan@gmail.com', '5f4dcc3b5aa765d61d8327deb882cf99'),
(4, 'Patricia S Caldwell', 'Marketing', 'caldwell@gmail.com', '5f4dcc3b5aa765d61d8327deb882cf99'),
(5, 'Mark Lail', 'Customer Support', 'mark@gmail.com', '5f4dcc3b5aa765d61d8327deb882cf99'),
(6, 'Ashly', 'Customer Support', 'ashley@gmail.com', '5f4dcc3b5aa765d61d8327deb882cf99'),
(8, 'cmtien', 'Development', 'cmtien@ctump.edu.vn', '50f89fdd2ca0ab3e698ababf17f5bf32');

--
-- Chỉ mục cho các bảng đã đổ
--

--
-- Chỉ mục cho bảng `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`id`);

--
-- Chỉ mục cho bảng `leaves`
--
ALTER TABLE `leaves`
  ADD PRIMARY KEY (`id`);

--
-- Chỉ mục cho bảng `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT cho các bảng đã đổ
--

--
-- AUTO_INCREMENT cho bảng `admin`
--
ALTER TABLE `admin`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT cho bảng `leaves`
--
ALTER TABLE `leaves`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT cho bảng `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
