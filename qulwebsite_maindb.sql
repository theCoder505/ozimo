-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: May 29, 2024 at 09:53 AM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.1.25

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `qulwebsite`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `sno` int(111) NOT NULL,
  `email` varchar(350) NOT NULL,
  `password` text NOT NULL,
  `otp` varchar(6) DEFAULT NULL,
  `last_login_ip` varchar(200) DEFAULT NULL,
  `otp_sent_time` text DEFAULT NULL,
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`sno`, `email`, `password`, `otp`, `last_login_ip`, `otp_sent_time`, `updated_at`, `created_at`) VALUES
(1, 'coderash7867@gmail.com', '$2y$10$qzIly5xmIzgo93C.8/xgReeUwKMTvy8rC8bkTCO8u8MybVocxkrU6', '381406', 'http://127.0.0.1:5500', '1707685104', '2021-12-28 15:21:29', '2021-12-28 15:20:32');

-- --------------------------------------------------------

--
-- Table structure for table `asking_shedules`
--

CREATE TABLE `asking_shedules` (
  `sno` int(111) NOT NULL,
  `requested_by_id` varchar(200) NOT NULL,
  `kids_profile_uid` varchar(111) DEFAULT NULL,
  `course_serial` varchar(200) DEFAULT NULL,
  `shedule_unique_id` varchar(200) NOT NULL,
  `shedule_asking_to` varchar(200) NOT NULL,
  `duration` varchar(200) NOT NULL,
  `notes` text NOT NULL,
  `type` text NOT NULL DEFAULT 'Private',
  `shift_time` varchar(200) NOT NULL,
  `asking_date` varchar(200) NOT NULL,
  `status` varchar(200) DEFAULT 'pending',
  `updated_at` date NOT NULL DEFAULT current_timestamp(),
  `created_at` date NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `asking_shedules`
--

INSERT INTO `asking_shedules` (`sno`, `requested_by_id`, `kids_profile_uid`, `course_serial`, `shedule_unique_id`, `shedule_asking_to`, `duration`, `notes`, `type`, `shift_time`, `asking_date`, `status`, `updated_at`, `created_at`) VALUES
(3, '47836174', '36711500', '4', 'OZR32044', '92586025', '15', 'This is my talented boy prepearing for TOFFEL!', 'Private', '9:00PM', '2024-03-12', 'pending', '2024-03-13', '2024-03-13'),
(4, '47836174', '36711500', '5', 'HVX21428', '92586025', '15', 'This is my talented boy prepearing for GRE!', 'Private', '10:00PM', '2024-03-12', 'approved', '2024-03-13', '2024-03-13'),
(5, '47836174', '36711500', '4', 'GVJ29788', '92586025', '15', 'This is payment full steps!.', 'Private', '11:00AM', '2024-03-15', 'approved', '2024-03-15', '2024-03-15'),
(6, '47836174', '15156664', '5', 'DJS70103', '92586025', '45', 'gfdgfdgd', 'Private', '3:00PM', '2024-03-15', 'approved', '2024-03-15', '2024-03-15'),
(7, '47836174', '36711500', '4', 'PCD25442', '92586025', '15', 'sdsadsad', 'Private', '4:00PM', '2024-03-15', 'approved', '2024-03-15', '2024-03-15'),
(8, '47836174', '36711500', '5', 'MPQ84136', '92586025', '15', 'sdfdsffds', 'Private', '5:00PM', '2024-03-15', 'approved', '2024-03-15', '2024-03-15'),
(9, '47836174', '15156664', '6', 'KMA42435', '92586025', '30', 'jhgjhhjg', 'Private', '9:00PM', '2024-03-15', 'approved', '2024-03-16', '2024-03-16'),
(10, '47836174', '15156664', '4', 'IGM88401', '92586025', '15', 'fdsfdsffds', 'Private', '5:00PM', '2024-03-16', 'approved', '2024-03-16', '2024-03-16'),
(11, '47836174', '15156664', '6', 'HPC22907', '92586025', '15', 'this is GRE...', 'Private', '6:00PM', '2024-03-16', 'approved', '2024-03-16', '2024-03-16'),
(12, '47836174', '36711500', '4', 'TCU96776', '92586025', '15', 'this is for my younger child.', 'Private', '1:00PM', '2024-03-17', 'approved', '2024-03-17', '2024-03-17');

-- --------------------------------------------------------

--
-- Table structure for table `blocklist`
--

CREATE TABLE `blocklist` (
  `sno` int(111) NOT NULL,
  `userid` varchar(100) NOT NULL,
  `blockto` varchar(100) NOT NULL,
  `time` date NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `bookings`
--

CREATE TABLE `bookings` (
  `sno` int(111) NOT NULL,
  `booking_unique_id` varchar(200) NOT NULL,
  `booker_id` varchar(200) NOT NULL,
  `kids_profile_uid` varchar(111) DEFAULT NULL,
  `shedule_of_user_id` varchar(200) NOT NULL,
  `shedule_serial` varchar(200) NOT NULL,
  `selected_course` text DEFAULT NULL,
  `asking_date` date DEFAULT NULL,
  `duration` varchar(200) NOT NULL,
  `type` varchar(200) NOT NULL,
  `shift_time` varchar(200) NOT NULL,
  `status` varchar(200) NOT NULL DEFAULT 'pending',
  `start_time` timestamp NOT NULL DEFAULT current_timestamp(),
  `join_time` timestamp NOT NULL DEFAULT current_timestamp(),
  `meeting_time` varchar(200) NOT NULL DEFAULT '0',
  `end_time` timestamp NOT NULL DEFAULT current_timestamp(),
  `student_meet_time` varchar(100) DEFAULT '0',
  `ended_by` varchar(10) DEFAULT NULL,
  `withdrawn` varchar(200) NOT NULL DEFAULT 'no',
  `claimed` varchar(10) NOT NULL DEFAULT 'no',
  `updated_at` date NOT NULL DEFAULT current_timestamp(),
  `created_at` date NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `bookings`
--

INSERT INTO `bookings` (`sno`, `booking_unique_id`, `booker_id`, `kids_profile_uid`, `shedule_of_user_id`, `shedule_serial`, `selected_course`, `asking_date`, `duration`, `type`, `shift_time`, `status`, `start_time`, `join_time`, `meeting_time`, `end_time`, `student_meet_time`, `ended_by`, `withdrawn`, `claimed`, `updated_at`, `created_at`) VALUES
(5, 'OAQ27453', '47836174', '36711500', '92586025', '5', 'GRE Preperation', '2024-03-12', '15', 'Private', '10:00PM', 'ended', '2024-03-12 20:36:44', '2024-03-15 11:40:28', '989531', '2024-05-20 14:01:47', '951693', 'tutor', 'no', 'no', '2024-03-13', '2024-03-13'),
(6, 'FCX56506', '47836174', '36711500', '92586025', '6', 'TOFFEL Super Preperation', '2024-03-15', '15', 'Private', '11:00AM', 'ended', '2024-04-23 13:38:49', '2024-03-15 11:40:28', '645885', '2024-05-28 02:50:32', '645885', 'tutor', 'no', 'no', '2024-03-15', '2024-03-15'),
(7, 'PKC71285', '47836174', '36711500', '92586025', '7', 'TOFFEL Super Preperation', '2024-03-15', '15', 'Private', '11:00AM', 'started', '2024-03-15 05:54:53', '2024-03-15 05:55:37', '0', '2024-03-15 10:56:02', '0', NULL, 'no', 'no', '2024-03-15', '2024-03-15'),
(8, 'MTX24063', '47836174', '15156664', '92586025', '8', 'GRE Preperation', '2024-03-15', '15', 'Private', '3:00PM', 'ended', '2024-03-15 09:57:36', '2024-03-15 09:57:39', '258699', '2024-05-14 07:14:23', '258688', 'tutor', 'no', 'no', '2024-03-15', '2024-03-15'),
(9, 'YDQ89310', '47836174', '36711500', '92586025', '9', 'TOFFEL Super Preperation', '2024-03-15', '15', 'Private', '4:00PM', 'ended', '2024-03-15 10:52:17', '2024-03-15 10:52:20', '12', '2024-03-15 10:55:05', '15', NULL, 'no', 'no', '2024-03-15', '2024-03-15'),
(10, 'FWB59632', '47836174', '36711500', '92586025', '10', 'GRE Preperation', '2024-03-15', '15', 'Private', '5:00PM', 'ended', '2024-03-15 11:03:37', '2024-03-15 11:12:12', '15', '2024-03-15 11:15:08', '9', NULL, 'no', 'no', '2024-03-15', '2024-03-15'),
(11, 'HGA38848', '47836174', '15156664', '92586025', '11', 'GRE Preperation 5', '2024-03-15', '30', 'Private', '9:00PM', 'absent', '2024-03-15 15:42:15', '2024-03-15 15:39:37', '7', '2024-03-15 21:25:25', '50', NULL, 'no', 'no', '2024-03-16', '2024-03-16'),
(12, 'ZXK13626', '47836174', '15156664', '92586025', '12', 'TOFFEL Super Preperation', '2024-03-16', '30', 'Private', '5:00PM', 'ended', '2024-03-16 11:54:08', '2024-03-16 11:52:24', '463', '2024-03-16 11:57:40', '463', NULL, 'no', 'no', '2024-03-16', '2024-03-16'),
(13, 'GZE60378', '47836174', '15156664', '92586025', '13', 'GRE Preperation 5', '2024-03-16', '45', 'Private', '7:00PM', 'ended', '2024-03-16 13:42:44', '2024-03-16 13:42:47', '45', '2024-03-16 13:42:49', '45', 'tutor', 'no', 'no', '2024-03-16', '2024-03-16'),
(14, 'MJY93440', '47836174', '36711500', '92586025', '14', 'TOFFEL Super Preperation', '2024-03-17', '30', 'Private', '1:00PM', 'ended', '2024-03-17 07:19:03', '2024-03-17 07:19:06', '30', '2024-03-17 07:19:33', '30', 'tutor', 'no', 'no', '2024-03-17', '2024-03-17');

-- --------------------------------------------------------

--
-- Table structure for table `chats`
--

CREATE TABLE `chats` (
  `sno` int(111) NOT NULL,
  `sender_id` varchar(10) NOT NULL,
  `receiver_id` varchar(10) NOT NULL,
  `message` text NOT NULL,
  `time` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `chats`
--

INSERT INTO `chats` (`sno`, `sender_id`, `receiver_id`, `message`, `time`) VALUES
(1, '47836174', '92586025', 'C 2 W', '2024-05-05 19:57:41'),
(2, '88887766', '92586025', 'R 2 W', '2024-05-05 19:57:53'),
(3, '92586025', '31324564', 'W 2 R', '2024-05-05 19:58:01'),
(4, '31324564', '92586025', 'R 2 W', '2024-05-05 20:00:10'),
(5, '92586025', '88887766', 'Robert!', '2024-05-05 20:00:31'),
(6, '92586025', '47836174', 'Chris!', '2024-05-05 20:00:44'),
(7, '92586025', '31324564', 'Gayle', '2024-05-05 20:01:11'),
(8, '31324564', '92586025', 'William!', '2024-05-05 20:01:19'),
(9, '88887766', '92586025', 'William!', '2024-05-05 20:01:24'),
(10, '47836174', '92586025', 'William', '2024-05-05 20:01:29'),
(11, '92586025', '47836174', '?', '2024-05-05 20:01:41'),
(12, '92586025', '88887766', '?', '2024-05-05 20:01:49'),
(13, '92586025', '31324564', '?', '2024-05-05 20:01:54'),
(14, '31324564', '88887766', 'Robert?', '2024-05-05 20:02:23'),
(15, '88887766', '31324564', 'Galy?', '2024-05-05 20:02:32'),
(16, '31324564', '88887766', 'Good?', '2024-05-05 20:02:39'),
(17, '88887766', '31324564', 'Yeah!', '2024-05-05 20:02:46'),
(18, '88887766', '31324564', '...', '2024-05-05 20:02:47'),
(19, '31324564', '88887766', 'Cool', '2024-05-05 20:02:52'),
(20, '31324564', '47836174', 'Chris!', '2024-05-05 20:03:35'),
(21, '47836174', '31324564', 'Yup Gayle?', '2024-05-05 20:03:47'),
(22, '88887766', '92586025', 'dfsfds', '2024-05-05 20:49:14'),
(23, '47836174', '92586025', 'dsfsfds', '2024-05-05 20:49:19'),
(24, '31324564', '92586025', 'Robert?', '2024-05-05 20:49:51'),
(25, '31324564', '92586025', 'Hey William!', '2024-05-05 20:52:21'),
(26, '31324564', '92586025', 'William', '2024-05-05 20:53:09'),
(27, '31324564', '92586025', 'Wilsuu!', '2024-05-05 20:53:53'),
(28, '31324564', '92586025', 'Wills', '2024-05-05 20:54:08'),
(29, '31324564', '92586025', 'Hello!', '2024-05-05 20:59:01'),
(30, '31324564', '92586025', 'Hello William!', '2024-05-05 21:07:33'),
(31, '31324564', '92586025', 'Hey Bro!', '2024-05-05 21:07:49'),
(32, '31324564', '92586025', 'Bro!', '2024-05-05 21:08:59'),
(33, '31324564', '92586025', 'Brother!', '2024-05-05 21:09:54'),
(34, '31324564', '92586025', '?', '2024-05-05 21:11:15'),
(35, '92586025', '31324564', 'Hey Broh!', '2024-05-05 21:11:30'),
(36, '92586025', '47836174', 'Holllasss', '2024-05-05 21:11:53'),
(37, '31324564', '92586025', 'How are you?', '2024-05-05 21:12:03'),
(38, '31324564', '92586025', 'Good. you?', '2024-05-05 21:13:44'),
(39, '92586025', '31324564', 'Let\'s go to Midan!', '2024-05-05 21:18:18'),
(40, '92586025', '88887766', 'Hey, Robert!', '2024-05-05 21:18:39'),
(41, '31324564', '92586025', 'Let\'s', '2024-05-05 21:18:44'),
(42, '31324564', '92586025', 'Good!', '2024-05-05 21:20:52'),
(43, '31324564', '92586025', 'vibdes!', '2024-05-05 21:21:15'),
(44, '88887766', '92586025', 'This is testing the translator', '2024-05-14 12:51:39'),
(45, '88887766', '92586025', 'This is another', '2024-05-14 12:52:16'),
(46, '92586025', '88887766', 'Hmm okay!', '2024-05-14 12:55:05'),
(47, '88887766', '92586025', 'Cool!', '2024-05-14 12:55:15'),
(48, '92586025', '88887766', 'Yup!', '2024-05-14 12:55:19'),
(49, '88887766', '92586025', 'Working fine!', '2024-05-14 12:55:26'),
(50, '92586025', '88887766', 'This is good!', '2024-05-14 12:55:32'),
(51, '88887766', '92586025', 'Surely it is!', '2024-05-14 12:55:39'),
(52, '92586025', '88887766', 'I like this', '2024-05-14 12:55:44'),
(53, '88887766', '92586025', 'Me too', '2024-05-14 12:55:47'),
(54, '88004475', '92586025', 'Hey William!', '2024-05-14 13:17:53'),
(55, '92586025', '88004475', 'Hi Walker!', '2024-05-14 13:18:22'),
(56, '88004475', '92586025', 'How are you?', '2024-05-14 13:18:29'),
(57, '92586025', '88004475', 'I am good! yeah!', '2024-05-14 13:18:38'),
(58, '88887766', '92586025', 'Hey, William!', '2024-05-14 13:18:51'),
(59, '92586025', '88887766', 'Yup, what?', '2024-05-14 13:18:59'),
(60, '88887766', '92586025', 'Is the thing okay?', '2024-05-14 13:19:14'),
(61, '88004475', '92586025', 'Can u please check the translator?', '2024-05-14 13:19:24'),
(62, '92586025', '88887766', 'yeah it is!', '2024-05-14 13:19:36'),
(63, '88887766', '92586025', 'sure?', '2024-05-14 13:19:41'),
(64, '92586025', '88004475', 'Yeah, what u seeing?', '2024-05-14 13:20:05'),
(65, '88004475', '92586025', 'I am seeing it as good!..', '2024-05-14 13:20:24'),
(66, '92586025', '88004475', 'Than it\'s fine, yeah!', '2024-05-14 13:20:33'),
(67, '92586025', '88887766', 'Yeah, i am preety sure about this.', '2024-05-14 13:20:58'),
(68, '88887766', '92586025', 'then good!...', '2024-05-14 13:21:03'),
(69, '88004475', '92586025', 'Cool', '2024-05-14 13:22:56'),
(70, '88887766', '88004475', 'Walker?', '2024-05-14 13:23:23'),
(71, '88004475', '88887766', 'Yeah?', '2024-05-14 13:23:31'),
(72, '92586025', '88887766', 'All good?', '2024-05-14 13:23:37'),
(73, '88887766', '92586025', 'yeah, william!', '2024-05-14 13:23:55'),
(74, '92586025', '88004475', 'Yup, it is!...', '2024-05-14 13:23:59'),
(75, '88004475', '92586025', 'sure!', '2024-05-14 13:24:03'),
(76, '88004475', '88887766', 'Please say', '2024-05-14 13:24:12'),
(77, '88887766', '88004475', 'I am happy', '2024-05-14 13:24:20'),
(78, '88887766', '88004475', 'with how it is working!...', '2024-05-14 13:24:28'),
(79, '88004475', '88887766', 'me too...', '2024-05-14 13:24:35'),
(80, '92586025', '88004475', 'I am glad!', '2024-05-14 13:24:42'),
(81, '88004475', '92586025', 'Why bro?', '2024-05-14 13:24:49'),
(82, '88887766', '88004475', 'it\'s seeming all good!', '2024-05-14 13:24:59'),
(83, '88004475', '88887766', 'Yeah it really is!', '2024-05-14 13:25:07'),
(84, '92586025', '88004475', 'Hurrah!', '2024-05-14 13:25:14'),
(85, '88004475', '92586025', 'Haha!', '2024-05-14 13:25:21'),
(86, '92586025', '88004475', 'Cooolzzz', '2024-05-14 13:28:25'),
(87, '88004475', '92586025', 'Yup!', '2024-05-14 13:28:41'),
(88, '92586025', '88004475', 'Good!', '2024-05-14 13:28:49'),
(89, '88004475', '92586025', 'Yeah, all good!', '2024-05-14 13:28:55'),
(90, '92586025', '88004475', 'I am glad really!', '2024-05-14 13:29:04'),
(91, '88004475', '92586025', 'Me too!', '2024-05-14 13:29:23'),
(92, '92586025', '47836174', 'Honey?', '2024-05-14 13:32:22'),
(93, '92586025', '88004475', 'it\'s a looooooooooooooooooooooooooooooooooooooooooooong text', '2024-05-14 13:32:51'),
(94, '92586025', '88004475', 'it\'s a looooooooooooooooooooooooooooooooooooooooooooong textit\'s a looooooooooooooooooooooooooooooooooooooooooooong textit\'s a looooooooooooooooooooooooooooooooooooooooooooong textit\'s a looooooooooooooooooooooooooooooooooooooooooooong textit\'s a looooooooooooooooooooooooooooooooooooooooooooong textit\'s a looooooooooooooooooooooooooooooooooooooooooooong textit\'s a looooooooooooooooooooooooooooooooooooooooooooong textit\'s a looooooooooooooooooooooooooooooooooooooooooooong textit\'s a looooooooooooooooooooooooooooooooooooooooooooong textit\'s a looooooooooooooooooooooooooooooooooooooooooooong textit\'s a looooooooooooooooooooooooooooooooooooooooooooong textit\'s a looooooooooooooooooooooooooooooooooooooooooooong textit\'s a looooooooooooooooooooooooooooooooooooooooooooong textit\'s a looooooooooooooooooooooooooooooooooooooooooooong textit\'s a looooooooooooooooooooooooooooooooooooooooooooong textit\'s a looooooooooooooooooooooooooooooooooooooooooooong textit\'s a looooooooooooooooooooooooooooooooooooooooooooong textit\'s a looooooooooooooooooooooooooooooooooooooooooooong textit\'s a looooooooooooooooooooooooooooooooooooooooooooong textit\'s a looooooooooooooooooooooooooooooooooooooooooooong textit\'s a looooooooooooooooooooooooooooooooooooooooooooong text', '2024-05-14 13:34:08'),
(95, '88004475', '92586025', 'message_Val_to_show_sidemessage_Val_to_show_sidemessage_Val_to_show_sidemessage_Val_to_show_sidemessage_Val_to_show_sidemessage_Val_to_show_sidemessage_Val_to_show_sidemessage_Val_to_show_sidemessage_Val_to_show_sidemessage_Val_to_show_sidemessage_Val_to_show_sidemessage_Val_to_show_sidemessage_Val_to_show_sidemessage_Val_to_show_sidemessage_Val_to_show_sidemessage_Val_to_show_sidemessage_Val_to_show_sidemessage_Val_to_show_sidemessage_Val_to_show_sidemessage_Val_to_show_side', '2024-05-14 13:38:04'),
(96, '88004475', '92586025', 'Looooooooooooooooooooooooooooooooooooooooooooong Textit\'s A Looooooooooooooooooooooooooooooooooooooooooooong Textit\'s A Looooooooooooooooooooooooooooooooooooooooooooong Textit\'s A Looooooooooooooooooooooooooooooooooooooooooooong Textit\'s A LooooooooooooooooooooLooooooooooooooooooooooooooooooooooooooooooooong Textit\'s A Looooooooooooooooooooooooooooooooooooooooooooong Textit\'s A Looooooooooooooooooooooooooooooooooooooooooooong Textit\'s A Looooooooooooooooooooooooooooooooooooooooooooong Textit\'s A LooooooooooooooooooooLooooooooooooooooooooooooooooooooooooooooooooong Textit\'s A Looooooooooooooooooooooooooooooooooooooooooooong Textit\'s A Looooooooooooooooooooooooooooooooooooooooooooong Textit\'s A Looooooooooooooooooooooooooooooooooooooooooooong Textit\'s A LooooooooooooooooooooLooooooooooooooooooooooooooooooooooooooooooooong Textit\'s A Looooooooooooooooooooooooooooooooooooooooooooong Textit\'s A Looooooooooooooooooooooooooooooooooooooooooooong Textit\'s A Looooooooooooooooooooooooooooooooooooooooooooong Textit\'s A LooooooooooooooooooooLooooooooooooooooooooooooooooooooooooooooooooong Textit\'s A Looooooooooooooooooooooooooooooooooooooooooooong Textit\'s A Looooooooooooooooooooooooooooooooooooooooooooong Textit\'s A Looooooooooooooooooooooooooooooooooooooooooooong Textit\'s A LooooooooooooooooooooLooooooooooooooooooooooooooooooooooooooooooooong Textit\'s A Looooooooooooooooooooooooooooooooooooooooooooong Textit\'s A Looooooooooooooooooooooooooooooooooooooooooooong Textit\'s A Looooooooooooooooooooooooooooooooooooooooooooong Textit\'s A LooooooooooooooooooooLooooooooooooooooooooooooooooooooooooooooooooong Textit\'s A Looooooooooooooooooooooooooooooooooooooooooooong Textit\'s A Looooooooooooooooooooooooooooooooooooooooooooong Textit\'s A Looooooooooooooooooooooooooooooooooooooooooooong Textit\'s A LooooooooooooooooooooLooooooooooooooooooooooooooooooooooooooooooooong Textit\'s A Looooooooooooooooooooooooooooooooooooooooooooong Textit\'s A Looooooooooooooooooooooooooooooooooooooooooooong Textit\'s A Looooooooooooooooooooooooooooooooooooooooooooong Textit\'s A LooooooooooooooooooooLooooooooooooooooooooooooooooooooooooooooooooong Textit\'s A Looooooooooooooooooooooooooooooooooooooooooooong Textit\'s A Looooooooooooooooooooooooooooooooooooooooooooong Textit\'s A Looooooooooooooooooooooooooooooooooooooooooooong Textit\'s A LooooooooooooooooooooLooooooooooooooooooooooooooooooooooooooooooooong Textit\'s A Looooooooooooooooooooooooooooooooooooooooooooong Textit\'s A Looooooooooooooooooooooooooooooooooooooooooooong Textit\'s A Looooooooooooooooooooooooooooooooooooooooooooong Textit\'s A Loooooooooooooooooooo', '2024-05-14 13:49:27'),
(97, '88004475', '92586025', 'LooooooooooooooooooooLooooooooooooooooooooooooooooooooooooooooooooong Textit\'s A Looooooooooooooooooooooooooooooooooooooooooooong Textit\'s A Looooooooooooooooooooooooooooooooooooooooooooong Textit\'s A Looooooooooooooooooooooooooooooooooooooooooooong Textit\'s A LooooooooooooooooooooLooooooooooooooooooooooooooooooooooooooooooooong Textit\'s A Looooooooooooooooooooooooooooooooooooooooooooong Textit\'s A Looooooooooooooooooooooooooooooooooooooooooooong Textit\'s A Looooooooooooooooooooooooooooooooooooooooooooong Textit\'s A LooooooooooooooooooooLooooooooooooooooooooooooooooooooooooooooooooong Textit\'s A Looooooooooooooooooooooooooooooooooooooooooooong Textit\'s A Looooooooooooooooooooooooooooooooooooooooooooong Textit\'s A Looooooooooooooooooooooooooooooooooooooooooooong Textit\'s A Loooooooooooooooooooo', '2024-05-14 13:50:04'),
(98, '88004475', '92586025', 'LooooooooooooooooooooLooooooooooooooooooooooooooooooooooooooooooooong Textit\'s A Looooooooooooooooooooooooooooooooooooooooooooong Textit\'s A Looooooooooooooooooooooooooooooooooooooooooooong Textit\'s A Looooooooooooooooooooooooooooooooooooooooooooong Textit\'s A LooooooooooooooooooooLooooooooooooooooooooooooooooooooooooooooooooong Textit\'s A Looooooooooooooooooooooooooooooooooooooooooooong Textit\'s A Looooooooooooooooooooooooooooooooooooooooooooong Textit\'s A Looooooooooooooooooooooooooooooooooooooooooooong Textit\'s A LooooooooooooooooooooLooooooooooooooooooooooooooooooooooooooooooooong Textit\'s A Looooooooooooooooooooooooooooooooooooooooooooong Textit\'s A Looooooooooooooooooooooooooooooooooooooooooooong Textit\'s A Looooooooooooooooooooooooooooooooooooooooooooong Textit\'s A Loooooooooooooooooooo', '2024-05-14 13:51:15'),
(99, '88004475', '92586025', 'LooooooooooooooooooooLooooooooooooooooooooooooooooooooooooooooooooong Textit\'s A Looooooooooooooooooooooooooooooooooooooooooooong Textit\'s A Looooooooooooooooooooooooooooooooooooooooooooong Textit\'s A Looooooooooooooooooooooooooooooooooooooooooooong Textit\'s A LooooooooooooooooooooLooooooooooooooooooooooooooooooooooooooooooooong Textit\'s A Looooooooooooooooooooooooooooooooooooooooooooong Textit\'s A Looooooooooooooooooooooooooooooooooooooooooooong Textit\'s A Looooooooooooooooooooooooooooooooooooooooooooong Textit\'s A LooooooooooooooooooooLooooooooooooooooooooooooooooooooooooooooooooong Textit\'s A Looooooooooooooooooooooooooooooooooooooooooooong Textit\'s A Looooooooooooooooooooooooooooooooooooooooooooong Textit\'s A Looooooooooooooooooooooooooooooooooooooooooooong Textit\'s A Loooooooooooooooooooo', '2024-05-14 13:51:32'),
(100, '88004475', '92586025', 'HIII', '2024-05-14 13:52:00'),
(101, '88004475', '92586025', 'HIII', '2024-05-14 13:52:07'),
(102, '88004475', '92586025', 'Hello', '2024-05-14 14:53:33'),
(103, '92586025', '88004475', 'Hi!', '2024-05-14 14:53:39'),
(104, '88004475', '92586025', 'working?', '2024-05-14 14:53:48'),
(105, '92586025', '88004475', '??', '2024-05-14 14:54:27'),
(106, '88004475', '92586025', 'nknk', '2024-05-14 14:54:30'),
(107, '88004475', '92586025', 'oka', '2024-05-14 14:55:10'),
(108, '92586025', '88004475', 'Walker?', '2024-05-14 14:58:06'),
(109, '88004475', '92586025', 'Hey!', '2024-05-14 14:58:11'),
(110, '92586025', '88004475', 'Hey Walker?', '2024-05-14 15:00:01'),
(111, '88004475', '92586025', 'Hi William!', '2024-05-14 15:00:08'),
(112, '92586025', '88004475', 'Yeah?', '2024-05-14 15:00:51'),
(113, '92586025', '88004475', '??', '2024-05-14 15:01:03'),
(114, '88004475', '92586025', 'All good?', '2024-05-14 15:01:10'),
(115, '92586025', '88004475', 'probably so!', '2024-05-14 15:01:19'),
(116, '88004475', '88887766', 'nice to meet you!', '2024-05-14 15:01:28'),
(117, '88004475', '92586025', 'some probs found!', '2024-05-14 15:01:58'),
(118, '88004475', '88887766', 'nbjmnkm', '2024-05-14 15:02:32'),
(119, '88004475', '88887766', 'hhb', '2024-05-14 15:03:21'),
(120, '88004475', '88887766', 'dfsfs', '2024-05-14 15:03:43'),
(121, '88004475', '88887766', 'sdfsfs', '2024-05-14 15:03:45'),
(122, '88004475', '92586025', 'sdfdsf', '2024-05-14 15:03:48'),
(123, '92586025', '88004475', 'dfsfs', '2024-05-14 15:03:50'),
(124, '88004475', '92586025', 'dsfsds', '2024-05-14 15:03:53'),
(125, '88004475', '88887766', 'sdfdsfs', '2024-05-14 15:04:04'),
(126, '88004475', '92586025', 'fdsfdsf', '2024-05-14 15:04:10'),
(127, '92586025', '88004475', 'dfgdg', '2024-05-14 15:10:56'),
(128, '88004475', '92586025', 'dfgdfgdf', '2024-05-14 15:11:00'),
(129, '88004475', '88887766', 'fdgfd', '2024-05-14 15:11:06'),
(130, '88004475', '92586025', 'fgdgd', '2024-05-14 15:11:12'),
(131, '88004475', '88887766', 'fdgfd', '2024-05-14 15:11:18'),
(132, '88004475', '88887766', 'lasted', '2024-05-14 15:11:23'),
(133, '88004475', '92586025', 'Hey!', '2024-05-14 15:21:26'),
(134, '88004475', '88887766', 'Hi!', '2024-05-14 15:21:31'),
(135, '88004475', '88887766', 'gfhfh', '2024-05-14 15:21:44'),
(136, '88004475', '92586025', 'gfhgfhff', '2024-05-14 15:21:48'),
(137, '88004475', '92586025', 'Working??', '2024-05-14 15:21:52'),
(138, '92586025', '88004475', 'Yeah, it\'s good!', '2024-05-14 15:22:03'),
(139, '88004475', '92586025', 'Then fine!', '2024-05-14 15:22:09'),
(140, '88004475', '88887766', 'sdfsdfsd', '2024-05-14 15:22:24'),
(141, '92586025', '88887766', 'sdfdssd', '2024-05-14 15:22:28'),
(142, '88004475', '92586025', 'William?', '2024-05-14 15:22:41'),
(143, '92586025', '88004475', 'Yeah Walker?', '2024-05-14 15:22:48'),
(144, '88004475', '92586025', 'yeah, it\'s fine!', '2024-05-14 15:22:56'),
(145, '92586025', '88004475', 'That\'s great!...', '2024-05-14 15:23:05'),
(146, '88004475', '92586025', 'Hi', '2024-05-14 15:24:13'),
(147, '88004475', '92586025', 'Hello!', '2024-05-14 15:24:26'),
(148, '92586025', '88887766', 'fdgd', '2024-05-14 15:31:54'),
(149, '92586025', '88887766', 'Lasted!', '2024-05-14 15:38:12'),
(150, '92586025', '47836174', 'Final!', '2024-05-14 15:38:21'),
(151, '88004475', '92586025', 'fsdfsf', '2024-05-14 15:38:37'),
(152, '92586025', '88004475', 'sdfddsf', '2024-05-14 15:38:41'),
(153, '92586025', '31324564', 'sdffsd', '2024-05-14 15:38:45'),
(154, '88004475', '92586025', 'ddsfdsfsdf', '2024-05-14 15:38:48'),
(155, '88004475', '92586025', 'hi', '2024-05-14 15:40:51'),
(156, '88004475', '92586025', 'Hollas!', '2024-05-14 15:42:58'),
(157, '92586025', '88004475', 'Hamsa', '2024-05-14 15:43:14'),
(158, '88004475', '92586025', 'Yeah!', '2024-05-14 15:43:20'),
(159, '88004475', '92586025', 'sadadas', '2024-05-14 15:46:56'),
(160, '92586025', '88004475', 'sadsa', '2024-05-14 15:47:00'),
(161, '92586025', '88004475', 'dsadsad', '2024-05-14 15:47:03'),
(162, '88004475', '92586025', 'Hey, william!', '2024-05-14 15:53:07'),
(163, '88004475', '92586025', 'Hi!', '2024-05-14 15:53:32'),
(164, '88004475', '92586025', 'Hey!', '2024-05-14 15:54:50'),
(165, '88004475', '92586025', 'Hi!', '2024-05-14 15:56:18'),
(166, '88004475', '92586025', 'dfdsf', '2024-05-14 15:56:33'),
(167, '88004475', '92586025', 'Hey!\nSound?', '2024-05-14 16:09:34'),
(168, '88004475', '92586025', 'sound?', '2024-05-14 16:09:45'),
(169, '92586025', '88004475', 'Yup?\nSound?', '2024-05-14 16:10:16'),
(170, '92586025', '88004475', 'sound?', '2024-05-14 16:10:36'),
(171, '88004475', '92586025', 'okay?', '2024-05-14 16:10:54'),
(172, '88004475', '92586025', '??', '2024-05-14 16:11:11'),
(173, '88004475', '92586025', '??', '2024-05-14 16:11:32'),
(174, '88004475', '92586025', '??', '2024-05-14 16:11:40'),
(175, '88004475', '92586025', '??', '2024-05-14 16:11:55'),
(176, '88004475', '92586025', '??', '2024-05-14 16:14:45'),
(177, '88004475', '92586025', '??', '2024-05-14 16:14:51'),
(178, '88004475', '92586025', '??', '2024-05-14 16:14:57'),
(179, '88004475', '92586025', '??', '2024-05-14 16:15:08'),
(180, '88004475', '92586025', '???', '2024-05-14 16:15:15'),
(181, '88004475', '92586025', '???', '2024-05-14 16:15:22'),
(182, '88004475', '92586025', '??', '2024-05-14 16:15:28'),
(183, '88004475', '92586025', '??', '2024-05-14 16:15:38'),
(184, '88004475', '92586025', 'Good!', '2024-05-14 16:15:46'),
(185, '88004475', '88887766', 'Hollas!', '2024-05-14 16:17:03'),
(186, '92586025', '88004475', 'owh, Hi!', '2024-05-14 16:17:13'),
(187, '92586025', '88004475', 'Haha!', '2024-05-14 16:17:30'),
(188, '88887766', '92586025', 'saada', '2024-05-14 19:54:39'),
(189, '88887766', '92586025', 'Hi!', '2024-05-14 19:56:10'),
(190, '92586025', '88887766', 'Hello!', '2024-05-14 19:56:15'),
(191, '92586025', '88004475', 'Hollas', '2024-05-15 11:22:07');

-- --------------------------------------------------------

--
-- Table structure for table `courses`
--

CREATE TABLE `courses` (
  `sno` int(111) NOT NULL,
  `user_id` varchar(200) NOT NULL,
  `image` text NOT NULL,
  `title` text NOT NULL,
  `overview` text NOT NULL,
  `syllabus` text NOT NULL,
  `short_desc` text NOT NULL,
  `created_at` date NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `courses`
--

INSERT INTO `courses` (`sno`, `user_id`, `image`, `title`, `overview`, `syllabus`, `short_desc`, `created_at`) VALUES
(1, '92586025', '/assets/courseimages/1706778299_download (2).jpg', 'IELTS preperation 1', 'The Duolingo English Test is officially accepted by over 5000 universities and institutions worldwide, with more joining them every day. Send your test results to as many of them as you want, for free.\r\nThe Duolingo English Test is officially accepted by over 5000 universities and institutions worldwide, with more joining them every day. Send your test results to as many of them as you want, for free.\r\nThe Duolingo English Test is officially accepted by over 5000 universities and institutions worldwide, with more joining them every day. Send your test results to as many of them as you want, for free.The Duolingo English Test is officially accepted by over 5000 universities and institutions worldwide, with more joining them every day. Send your test results to as many of them as you want, for free.The Duolingo English Test is officially accepted by over 5000 universities and institutions worldwide, with more joining them every day. Send your test results to as many of them as you want, for free.\r\n\r\nThe Duolingo English Test is officially accepted by over 5000 universities and institutions worldwide, with more joining them every day. Send your test results to as many of them as you want, for free.', 'The Duolingo English Test is officially accepted by over 5000 universities and institutions worldwide, with more joining them every day. Send your test results to as many of them as you want, for free. The Duolingo English Test is officially accepted by over 5000 universities and institutions worldwide, with more joining them every day. Send your test results to as many of them as you want, for free.', 'The Duolingo English Test is officially accepted by over 5000 universities and institutions worldwide, with more joining them every day. Send your test results to as many of them as you want, for free', '2024-02-01'),
(2, '92586025', '/assets/courseimages/1706778299_download (2).jpg', 'IELTS preperation 2', 'The Duolingo English Test is officially accepted by over 5000 universities and institutions worldwide, with more joining them every day. Send your test results to as many of them as you want, for free.\r\nThe Duolingo English Test is officially accepted by over 5000 universities and institutions worldwide, with more joining them every day. Send your test results to as many of them as you want, for free.\r\nThe Duolingo English Test is officially accepted by over 5000 universities and institutions worldwide, with more joining them every day. Send your test results to as many of them as you want, for free.The Duolingo English Test is officially accepted by over 5000 universities and institutions worldwide, with more joining them every day. Send your test results to as many of them as you want, for free.The Duolingo English Test is officially accepted by over 5000 universities and institutions worldwide, with more joining them every day. Send your test results to as many of them as you want, for free.\r\n\r\nThe Duolingo English Test is officially accepted by over 5000 universities and institutions worldwide, with more joining them every day. Send your test results to as many of them as you want, for free.', 'The Duolingo English Test is officially accepted by over 5000 universities and institutions worldwide, with more joining them every day. Send your test results to as many of them as you want, for free. The Duolingo English Test is officially accepted by over 5000 universities and institutions worldwide, with more joining them every day. Send your test results to as many of them as you want, for free.', 'The Duolingo English Test is officially accepted by over 5000 universities and institutions worldwide, with more joining them every day. Send your test results to as many of them as you want, for free', '2024-02-01'),
(3, '92586025', '/assets/courseimages/1706780023_GRE.png', 'GRE Preperation 2', 'The Duolingo English Test is officially accepted by over 5000 universities and institutions worldwide, with more joining them every day. Send your test results to as many of them as you want, for free.\r\nThe Duolingo English Test is officially accepted by over 5000 universities and institutions worldwide, with more joining them every day. Send your test results to as many of them as you want, for free.\r\nThe Duolingo English Test is officially accepted by over 5000 universities and institutions worldwide, with more joining them every day. Send your test results to as many of them as you want, for free.The Duolingo English Test is officially accepted by over 5000 universities and institutions worldwide, with more joining them every day. Send your test results to as many of them as you want, for free.The Duolingo English Test is officially accepted by over 5000 universities and institutions worldwide, with more joining them every day. Send your test results to as many of them as you want, for free.\r\n\r\nThe Duolingo English Test is officially accepted by over 5000 universities and institutions worldwide, with more joining them every day. Send your test results to as many of them as you want, for free.', 'The Duolingo English Test is officially accepted by over 5000 universities and institutions worldwide, with more joining them every day. Send your test results to as many of them as you want, for free. The Duolingo English Test is officially accepted by over 5000 universities and institutions worldwide, with more joining them every day. Send your test results to as many of them as you want, for free.', 'The Duolingo English Test is officially accepted by over 5000 universities and institutions worldwide, with more joining them every day. Send your test results to as many of them as you want, for free', '2024-02-01'),
(4, '92586025', '/assets/courseimages/1706780112_How-to-prepare-for-TOEFL-online.jpg', 'TOFFEL Super Preperation', 'The Duolingo English Test is officially accepted by over 5000 universities and institutions worldwide, with more joining them every day. Send your test results to as many of them as you want, for free.\r\nThe Duolingo English Test is officially accepted by over 5000 universities and institutions worldwide, with more joining them every day. Send your test results to as many of them as you want, for free.\r\nThe Duolingo English Test is officially accepted by over 5000 universities and institutions worldwide, with more joining them every day. Send your test results to as many of them as you want, for free.The Duolingo English Test is officially accepted by over 5000 universities and institutions worldwide, with more joining them every day. Send your test results to as many of them as you want, for free.The Duolingo English Test is officially accepted by over 5000 universities and institutions worldwide, with more joining them every day. Send your test results to as many of them as you want, for free.\r\n\r\nThe Duolingo English Test is officially accepted by over 5000 universities and institutions worldwide, with more joining them every day. Send your test results to as many of them as you want, for free.', 'The Duolingo English Test is officially accepted by over 5000 universities and institutions worldwide, with more joining them every day. Send your test results to as many of them as you want, for free. The Duolingo English Test is officially accepted by over 5000 universities and institutions worldwide, with more joining them every day. Send your test results to as many of them as you want, for free.', 'The Duolingo English Test is officially accepted by over 5000 universities and institutions worldwide, with more joining them every day. Send your test results to as many of them as you want, for free', '2024-02-01'),
(5, '92586025', '/assets/courseimages/1706779898_GRE.png', 'GRE Preperation', 'The Duolingo English Test is officially accepted by over 5000 universities and institutions worldwide, with more joining them every day. Send your test results to as many of them as you want, for free.\r\nThe Duolingo English Test is officially accepted by over 5000 universities and institutions worldwide, with more joining them every day. Send your test results to as many of them as you want, for free.\r\nThe Duolingo English Test is officially accepted by over 5000 universities and institutions worldwide, with more joining them every day. Send your test results to as many of them as you want, for free.The Duolingo English Test is officially accepted by over 5000 universities and institutions worldwide, with more joining them every day. Send your test results to as many of them as you want, for free.The Duolingo English Test is officially accepted by over 5000 universities and institutions worldwide, with more joining them every day. Send your test results to as many of them as you want, for free.\r\n\r\nThe Duolingo English Test is officially accepted by over 5000 universities and institutions worldwide, with more joining them every day. Send your test results to as many of them as you want, for free.', 'The Duolingo English Test is officially accepted by over 5000 universities and institutions worldwide, with more joining them every day. Send your test results to as many of them as you want, for free. The Duolingo English Test is officially accepted by over 5000 universities and institutions worldwide, with more joining them every day. Send your test results to as many of them as you want, for free.', 'The Duolingo English Test is officially accepted by over 5000 universities and institutions worldwide, with more joining them every day. Send your test results to as many of them as you want, for free', '2024-02-01'),
(6, '92586025', '/assets/courseimages/1706779898_GRE.png', 'GRE Preperation 5', 'The Duolingo English Test is officially accepted by over 5000 universities and institutions worldwide, with more joining them every day. Send your test results to as many of them as you want, for free.\r\nThe Duolingo English Test is officially accepted by over 5000 universities and institutions worldwide, with more joining them every day. Send your test results to as many of them as you want, for free.\r\nThe Duolingo English Test is officially accepted by over 5000 universities and institutions worldwide, with more joining them every day. Send your test results to as many of them as you want, for free.The Duolingo English Test is officially accepted by over 5000 universities and institutions worldwide, with more joining them every day. Send your test results to as many of them as you want, for free.The Duolingo English Test is officially accepted by over 5000 universities and institutions worldwide, with more joining them every day. Send your test results to as many of them as you want, for free.\r\n\r\nThe Duolingo English Test is officially accepted by over 5000 universities and institutions worldwide, with more joining them every day. Send your test results to as many of them as you want, for free.', 'The Duolingo English Test is officially accepted by over 5000 universities and institutions worldwide, with more joining them every day. Send your test results to as many of them as you want, for free. The Duolingo English Test is officially accepted by over 5000 universities and institutions worldwide, with more joining them every day. Send your test results to as many of them as you want, for free.', 'The Duolingo English Test is officially accepted by over 5000 universities and institutions worldwide, with more joining them every day. Send your test results to as many of them as you want, for free', '2024-02-01');

-- --------------------------------------------------------

--
-- Table structure for table `earning_stat`
--

CREATE TABLE `earning_stat` (
  `sno` int(111) NOT NULL,
  `earning` varchar(200) NOT NULL,
  `released` varchar(200) NOT NULL,
  `amount_stores` varchar(200) NOT NULL,
  `lifetime_earning` varchar(200) NOT NULL,
  `created_at` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `favourites`
--

CREATE TABLE `favourites` (
  `sno` int(111) NOT NULL,
  `userid` varchar(100) NOT NULL,
  `favto` varchar(100) NOT NULL,
  `time` date NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `favourites`
--

INSERT INTO `favourites` (`sno`, `userid`, `favto`, `time`) VALUES
(5, '88887766', '92586025', '2024-03-05');

-- --------------------------------------------------------

--
-- Table structure for table `kids_profile`
--

CREATE TABLE `kids_profile` (
  `sno` int(111) NOT NULL,
  `profile_uid` varchar(10) NOT NULL,
  `added_by` varchar(200) NOT NULL,
  `englishlevel` varchar(100) NOT NULL,
  `profilefname` varchar(100) NOT NULL,
  `agerange` varchar(100) NOT NULL,
  `profileimg` text NOT NULL,
  `created_at` date NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `kids_profile`
--

INSERT INTO `kids_profile` (`sno`, `profile_uid`, `added_by`, `englishlevel`, `profilefname`, `agerange`, `profileimg`, `created_at`) VALUES
(1, '15156664', '47836174', '2', 'Jessica', '15', '/assets/userimages/1709937033_girl-studying-small-1.jpg', '2024-03-09'),
(2, '36711500', '47836174', '1', 'Richard Perker', '9', '/assets/userimages/1709938566_istockphoto-1357570149-612x612.jpg', '2024-03-09');

-- --------------------------------------------------------

--
-- Table structure for table `more_page_data`
--

CREATE TABLE `more_page_data` (
  `sno` int(111) NOT NULL,
  `page_name` text NOT NULL,
  `page_text` longtext NOT NULL,
  `time` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `more_page_data`
--

INSERT INTO `more_page_data` (`sno`, `page_name`, `page_text`, `time`) VALUES
(1, 'terms', '<p>We respect your privacy and are committed to protecting your personal information. This privacy policy outlines the type of information we collect, how we use it, and your rights in relation to your personal information. Information We Collect We may collect personal information from you when you visit our website, use our services, or contact us. The information we collect may include your name, email address, phone number, postal address, IP address, and other information that you provide to us. How We Use Your Information We use the information we collect to provide you with our services, to communicate with you, to process your requests, to improve our services, and to comply with legal obligations. We may also use your personal information to send you promotional or marketing materials, but we will only do so with your consent. You can opt-out of receiving such communications at any time. Third-Party Services We may use third-party services, such as analytics and advertising services, to help us operate our website and provide our services. These third-party services may collect and use your personal information in accordance with their own privacy policies. Security We take appropriate measures to protect your personal information from unauthorized access, use, or disclosure. However, no data transmission over the internet or any wireless network can be guaranteed to be 100% secure. Therefore, we cannot guarantee the security of your information. Your Rights You have the right to access, correct, or delete your personal information that we hold. You also have the right to object to the processing of your personal information, to restrict the processing of your personal information, and to lodge a complaint with a supervisory authority. Changes to This Policy We may update this privacy policy from time to time. We will notify you of any changes by posting the new privacy policy on this page. Contact Us If you have any questions or concerns about this privacy policy, please contact us at [insert contact information].</p>', '2023-05-01 05:48:23'),
(2, 'privacy', '<p>We respect your privacy and are committed to protecting your personal information. This privacy policy outlines the type of information we collect, how we use it, and your rights in relation to your personal information. Information We Collect We may collect personal information from you when you visit our website, use our services, or contact us. The information we collect may include your name, email address, phone number, postal address, IP address, and other information that you provide to us. How We Use Your Information We use the information we collect to provide you with our services, to communicate with you, to process your requests, to improve our services, and to comply with legal obligations. We may also use your personal information to send you promotional or marketing materials, but we will only do so with your consent. You can opt-out of receiving such communications at any time. Third-Party Services We may use third-party services, such as analytics and advertising services, to help us operate our website and provide our services. These third-party services may collect and use your personal information in accordance with their own privacy policies. Security We take appropriate measures to protect your personal information from unauthorized access, use, or disclosure. However, no data transmission over the internet or any wireless network can be guaranteed to be 100% secure. Therefore, we cannot guarantee the security of your information. Your Rights You have the right to access, correct, or delete your personal information that we hold. You also have the right to object to the processing of your personal information, to restrict the processing of your personal information, and to lodge a complaint with a supervisory authority. Changes to This Policy We may update this privacy policy from time to time. We will notify you of any changes by posting the new privacy policy on this page. Contact Us If you have any questions or concerns about this privacy policy, please contact us at [insert contact information].</p>', '2023-05-01 05:48:26');

-- --------------------------------------------------------

--
-- Table structure for table `notifications`
--

CREATE TABLE `notifications` (
  `sno` int(111) NOT NULL,
  `userid` varchar(256) NOT NULL,
  `message` text NOT NULL,
  `type` varchar(200) DEFAULT NULL,
  `time` date NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `notifications`
--

INSERT INTO `notifications` (`sno`, `userid`, `message`, `type`, `time`) VALUES
(1, '88887766', 'Schedule Booked Successfully!', 'shift', '2024-03-04'),
(2, '92586025', 'Someone booked a lesson on 2024-03-04 for the shift at: 8:00PM | Schedule UID: HKV69753', 'shift', '2024-03-04'),
(3, '88887766', 'Schedule Booked Successfully!', 'shift', '2024-03-04'),
(4, '92586025', 'Someone booked a Group schedule on 2024-03-07 for the shift at: 8:00PM | Schedule UID: WKD87412', 'shift', '2024-03-04'),
(5, '88887766', 'Schedule Booking Updated Successfully!', 'shift', '2024-03-04'),
(6, '92586025', 'Group schedule UID: DSF71892 is updated to 2024-03-07 for the shift at: 8:00PM', 'shift', '2024-03-04'),
(7, '88887766', 'Schedule Booked Successfully!', 'shift', '2024-03-04'),
(8, '92586025', 'Someone booked a Private schedule on 2024-03-07 for the shift at: 9:00PM | Schedule UID: HSD95394', 'shift', '2024-03-04'),
(9, '88887766', 'Schedule Booking Updated Successfully!', 'shift', '2024-03-04'),
(10, '92586025', 'Private schedule UID: WYF54759 is updated to 2024-03-07 for the shift at: 9:00PM', 'shift', '2024-03-04'),
(11, '88887766', 'Schedule Booking Updated Successfully!', 'shift', '2024-03-04'),
(12, '92586025', 'Private schedule UID: HSD95394 is updated to 2024-03-07 for the shift at: 9:00PM', 'shift', '2024-03-04'),
(13, '88887766', 'Schedule Booked Successfully!', 'shift', '2024-03-04'),
(14, '88004475', 'Someone booked a Group schedule on 2024-03-07 for the shift at: 7:00AM | Schedule UID: MOH62590', 'shift', '2024-03-04'),
(15, '88887766', 'Schedule Booked Successfully!', 'shift', '2024-03-05'),
(16, '92586025', 'Someone booked a Private schedule on 2024-03-05 for the shift at: 7:00AM | Schedule UID: GAX36793', 'shift', '2024-03-05'),
(17, '88887766', 'Schedule Booking Updated Successfully!', 'shift', '2024-03-05'),
(18, '92586025', 'Group schedule UID: GAX36793 is updated to 2024-03-05 for the shift at: 7:00AM', 'shift', '2024-03-05'),
(19, '88887766', 'Schedule Booked Successfully!', 'shift', '2024-03-05'),
(20, '92586025', 'Someone booked a Group schedule on 2024-03-05 for the shift at: 8:00AM | Schedule UID: PBQ41334', 'shift', '2024-03-05'),
(21, '88887766', 'Schedule Booking Updated Successfully!', 'shift', '2024-03-05'),
(22, '92586025', 'Group schedule UID: PBQ41334 is updated to 2024-03-05 for the shift at: 8:00AM', 'shift', '2024-03-05'),
(23, '47836174', 'Schedule Booked Successfully!', 'shift', '2024-03-09'),
(24, '92586025', 'Someone booked a Private schedule on 2024-03-07 for the shift at: 4:00PM | Schedule UID: AQZ55717', 'shift', '2024-03-09'),
(25, '47836174', 'Schedule Booked Successfully!', 'shift', '2024-03-09'),
(26, '88004475', 'Someone booked a Group schedule on 2024-03-07 for the shift at: 8:00AM | Schedule UID: EPB75420', 'shift', '2024-03-09'),
(27, '47836174', 'Schedule Booked Successfully!', 'shift', '2024-03-11'),
(28, '92586025', 'Someone booked a Private schedule on 2024-03-11 for the shift at: 4:00PM | Schedule UID: NFC60865', 'shift', '2024-03-11'),
(29, '47836174', 'Schedule Booked Successfully!', 'shift', '2024-03-12'),
(30, '92586025', 'Someone booked a Private schedule on 2024-03-11 for the shift at: 10:00PM | Schedule UID: PGR34423', 'shift', '2024-03-12'),
(31, '47836174', 'Schedule Booked Successfully!', 'shift', '2024-03-13'),
(32, '92586025', 'Someone booked a Private schedule on 2024-03-12 for the shift at: 9:00PM | Schedule UID: SME64209', 'shift', '2024-03-13'),
(33, '47836174', 'Schedule Booking Updated Successfully!', 'shift', '2024-03-13'),
(34, '92586025', 'Private schedule UID: SME64209 is updated to 2024-03-12 for the shift at: 9:00PM', 'shift', '2024-03-13'),
(35, '47836174', 'Schedule Booked Successfully!', 'shift', '2024-03-13'),
(36, '92586025', 'Someone booked a Private schedule on 2024-03-12 for the shift at: 9:00PM | Schedule UID: OZR32044', 'shift', '2024-03-13'),
(37, '47836174', 'Schedule Booked Successfully!', 'shift', '2024-03-13'),
(38, '92586025', 'Someone booked a Private schedule on 2024-03-12 for the shift at: 10:00PM | Schedule UID: HVX21428', 'shift', '2024-03-13'),
(39, '47836174', 'Schedule Booked Successfully!', 'shift', '2024-03-15'),
(40, '92586025', 'Someone booked a Private schedule on 2024-03-15 for the shift at: 11:00AM | Schedule UID: GVJ29788', 'shift', '2024-03-15'),
(41, '47836174', 'Schedule Booked Successfully!', 'shift', '2024-03-15'),
(42, '92586025', 'Someone booked a Private schedule on 2024-03-15 for the shift at: 3:00PM | Schedule UID: DJS70103', 'shift', '2024-03-15'),
(43, '47836174', 'Schedule Booked Successfully!', 'shift', '2024-03-15'),
(44, '92586025', 'Someone booked a Private schedule on 2024-03-15 for the shift at: 4:00PM | Schedule UID: PCD25442', 'shift', '2024-03-15'),
(45, '47836174', 'Schedule Booked Successfully!', 'shift', '2024-03-15'),
(46, '92586025', 'Someone booked a Private schedule on 2024-03-15 for the shift at: 5:00PM | Schedule UID: MPQ84136', 'shift', '2024-03-15'),
(47, '47836174', 'Schedule Booked Successfully!', 'shift', '2024-03-16'),
(48, '92586025', 'Someone booked a Private schedule on 2024-03-15 for the shift at: 9:00PM | Schedule UID: KMA42435', 'shift', '2024-03-16'),
(49, '47836174', 'Schedule Booked Successfully!', 'shift', '2024-03-16'),
(50, '92586025', 'Someone booked a Private schedule on 2024-03-16 for the shift at: 5:00PM | Schedule UID: IGM88401', 'shift', '2024-03-16'),
(51, '47836174', 'Schedule Booked Successfully!', 'shift', '2024-03-16'),
(52, '92586025', 'Someone booked a Private schedule on 2024-03-16 for the shift at: 6:00PM | Schedule UID: HPC22907', 'shift', '2024-03-16'),
(53, '47836174', 'Schedule Booked Successfully!', 'shift', '2024-03-17'),
(54, '92586025', 'Someone booked a Private schedule on 2024-03-17 for the shift at: 1:00PM | Schedule UID: TCU96776', 'shift', '2024-03-17');

-- --------------------------------------------------------

--
-- Table structure for table `payments`
--

CREATE TABLE `payments` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `subsription_name` text DEFAULT NULL,
  `subscriber_id` varchar(200) NOT NULL,
  `subsription_type` varchar(200) DEFAULT NULL,
  `payment_id` varchar(255) NOT NULL,
  `payer_id` varchar(255) NOT NULL,
  `payer_email` varchar(255) NOT NULL,
  `amount` double(10,2) NOT NULL,
  `currency` varchar(255) NOT NULL,
  `payment_status` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `payments`
--

INSERT INTO `payments` (`id`, `subsription_name`, `subscriber_id`, `subsription_type`, `payment_id`, `payer_id`, `payer_email`, `amount`, `currency`, `payment_status`, `created_at`, `updated_at`) VALUES
(11, NULL, '88887766', 'monthly', 'PAYID-MXHXYRQ8UA07859H7316514B', 'AJTFLJCVQ6SU8', 'sb-p47siw29581808@personal.example.com', 1680.00, 'USD', 'approved', '2024-01-05 15:16:38', '2024-01-05 15:16:38'),
(12, NULL, '88887766', 'monthly', 'PAYID-MXHX42I1C52255103472233N', 'AJTFLJCVQ6SU8', 'sb-p47siw29581808@personal.example.com', 1680.00, 'USD', 'approved', '2024-02-16 15:25:42', '2024-02-16 15:25:42'),
(14, '5hrs', '47836174', 'monthly', 'PAYID-MXXBKWQ5AH10879HA891774Y', 'AJTFLJCVQ6SU8', 'sb-p47siw29581808@personal.example.com', 390.00, 'EUR', 'approved', '2024-03-10 20:17:38', '2024-03-10 20:17:38');

-- --------------------------------------------------------

--
-- Table structure for table `payment_plans`
--

CREATE TABLE `payment_plans` (
  `sno` int(111) NOT NULL,
  `type` varchar(200) NOT NULL,
  `amount` varchar(200) NOT NULL,
  `services` varchar(200) DEFAULT NULL,
  `package_details` text DEFAULT NULL,
  `updated_at` date NOT NULL DEFAULT current_timestamp(),
  `created_at` date NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `payment_plans`
--

INSERT INTO `payment_plans` (`sno`, `type`, `amount`, `services`, `package_details`, `updated_at`, `created_at`) VALUES
(1, 'Weekly', '2,500', '[\"lorem\",\"lorem2\"]', 'Unlimited access to general conversation sessions and lesson plans', '2024-02-08', '2024-02-08'),
(2, 'Monthly', '4,328', '[\"lorem\",\"lorem2\"]', 'Unlimited access to general conversation sessions and lesson plans', '2024-02-08', '2024-02-08'),
(3, 'Yearly', '40,500', '[\"lorem\",\"lorem2\"]', 'Unlimited access to general conversation sessions and lesson plans', '2024-02-08', '2024-02-08');

-- --------------------------------------------------------

--
-- Table structure for table `pptx_slides`
--

CREATE TABLE `pptx_slides` (
  `sno` int(111) NOT NULL,
  `ppt_category` varchar(200) NOT NULL,
  `ppt_title` text NOT NULL,
  `ppt_slide_images` text NOT NULL,
  `created_at` date NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pptx_slides`
--

INSERT INTO `pptx_slides` (`sno`, `ppt_category`, `ppt_title`, `ppt_slide_images`, `created_at`) VALUES
(5, 'Ozimo Lessons', 'Ozimo Teaching', '[\"website\\/pptxslides\\/eca00a7ff20349aa86b731fa5a1dd8fc.PNG\",\"website\\/pptxslides\\/307b0fd4bba04c3c7a9af7ef693ae89e.PNG\",\"website\\/pptxslides\\/aa7eeaaf5db19b6fb43bd37989fbb7c2.PNG\",\"website\\/pptxslides\\/d581cd560e69df45b7b08dccfd5e0b92.PNG\",\"website\\/pptxslides\\/cc095dd22c7963e416c74d79f7e2c5bd.PNG\",\"website\\/pptxslides\\/245f29bad926a42a14504be3d757e12f.PNG\",\"website\\/pptxslides\\/72398d524cbbba6597eb2a9451599227.PNG\",\"website\\/pptxslides\\/99ee7bf97fbf157815b14b98b6752b12.PNG\",\"website\\/pptxslides\\/71a880139bff9564b4c051084a63ceaa.PNG\",\"website\\/pptxslides\\/44ee8015dba9baa5d71e2028ce15b15c.PNG\",\"website\\/pptxslides\\/644d66cff17db6c628cd4a44da42bbb1.PNG\",\"website\\/pptxslides\\/32bc463a9e8810fad0e2d21e58d76ed9.PNG\",\"website\\/pptxslides\\/b1f28b2e8b1560b2c61d3e00f07b8eb0.PNG\",\"website\\/pptxslides\\/027fb908555ae437442d7243b9c47d14.PNG\",\"website\\/pptxslides\\/22fddf30ade01905f81dd8e7cf7dc296.PNG\"]', '2024-05-05'),
(8, 'IELTS Lessons', 'IELTS Exam Preperation', '[\"website\\/pptxslides\\/eca00a7ff20349aa86b731fa5a1dd8fc.PNG\",\"website\\/pptxslides\\/307b0fd4bba04c3c7a9af7ef693ae89e.PNG\",\"website\\/pptxslides\\/aa7eeaaf5db19b6fb43bd37989fbb7c2.PNG\",\"website\\/pptxslides\\/d581cd560e69df45b7b08dccfd5e0b92.PNG\",\"website\\/pptxslides\\/cc095dd22c7963e416c74d79f7e2c5bd.PNG\",\"website\\/pptxslides\\/245f29bad926a42a14504be3d757e12f.PNG\",\"website\\/pptxslides\\/72398d524cbbba6597eb2a9451599227.PNG\",\"website\\/pptxslides\\/99ee7bf97fbf157815b14b98b6752b12.PNG\",\"website\\/pptxslides\\/71a880139bff9564b4c051084a63ceaa.PNG\",\"website\\/pptxslides\\/44ee8015dba9baa5d71e2028ce15b15c.PNG\",\"website\\/pptxslides\\/644d66cff17db6c628cd4a44da42bbb1.PNG\",\"website\\/pptxslides\\/32bc463a9e8810fad0e2d21e58d76ed9.PNG\",\"website\\/pptxslides\\/b1f28b2e8b1560b2c61d3e00f07b8eb0.PNG\",\"website\\/pptxslides\\/027fb908555ae437442d7243b9c47d14.PNG\",\"website\\/pptxslides\\/22fddf30ade01905f81dd8e7cf7dc296.PNG\"]', '2024-05-05');

-- --------------------------------------------------------

--
-- Table structure for table `ppt_categories`
--

CREATE TABLE `ppt_categories` (
  `sno` int(111) NOT NULL,
  `category_name` text NOT NULL,
  `created_at` date NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `ppt_categories`
--

INSERT INTO `ppt_categories` (`sno`, `category_name`, `created_at`) VALUES
(1, 'IELTS Lessons', '2024-05-05'),
(2, 'Ozimo Lessons', '2024-05-05');

-- --------------------------------------------------------

--
-- Table structure for table `pricing_packages`
--

CREATE TABLE `pricing_packages` (
  `sno` int(111) NOT NULL,
  `pacakage_type` text DEFAULT NULL,
  `package_name` text DEFAULT NULL,
  `package_amount` text DEFAULT NULL,
  `amount_per_seat` text DEFAULT NULL,
  `package_description` text DEFAULT NULL,
  `service_text` text DEFAULT NULL,
  `availibility` text DEFAULT NULL,
  `created_at` date DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pricing_packages`
--

INSERT INTO `pricing_packages` (`sno`, `pacakage_type`, `package_name`, `package_amount`, `amount_per_seat`, `package_description`, `service_text`, `availibility`, `created_at`) VALUES
(12, 'monthly', '30mints', '100', NULL, 'You can enroll maximum 30 minutes class-time over a week in this package.', '15 Minutes × 2 times a week', '1', '2024-03-10'),
(13, 'monthly', '30mints', '100', NULL, 'You can enroll maximum 30 minutes class-time over a week in this package.', '30 Minutes × 1 times a week', '1', '2024-03-10'),
(14, 'monthly', '30mints', '100', NULL, 'You can enroll maximum 30 minutes class-time over a week in this package.', 'Service for current month only', '1', '2024-03-10'),
(15, 'quarterly', '30mints', '270', NULL, 'You can enroll maximum 30 minutes class-time over a week in this package. This will stay for next 3 months.', '15 Minutes × 2 times a week × 12 weeks', '1', '2024-03-10'),
(16, 'quarterly', '30mints', '270', NULL, 'You can enroll maximum 30 minutes class-time over a week in this package. This will stay for next 3 months.', '30 Minutes × 1 times a week × 12 weeks', '1', '2024-03-10'),
(17, 'quarterly', '30mints', '270', NULL, 'You can enroll maximum 30 minutes class-time over a week in this package. This will stay for next 3 months.', 'Service for next three moths from today', '1', '2024-03-10'),
(18, 'yearly', '30mints', '900', NULL, 'You can enroll maximum 30 minutes class-time over a week for next one year in this package.', '15 Minutes × 2 times a week × 12 Months', '1', '2024-03-10'),
(19, 'yearly', '30mints', '900', NULL, 'You can enroll maximum 30 minutes class-time over a week for next one year in this package.', '30 Minutes × 1 times a week × 12 Months', '1', '2024-03-10'),
(20, 'yearly', '30mints', '900', NULL, 'You can enroll maximum 30 minutes class-time over a week for next one year in this package.', 'Service for next on year from today', '1', '2024-03-10'),
(21, 'monthly', '1hrs', '140', NULL, 'Enroll maximum 1Hour class-time over a week in the current month.', '15Minutes × 4times/Week/Month', '1', '2024-03-10'),
(22, 'monthly', '1hrs', '140', NULL, 'Enroll maximum 1Hour class-time over a week in the current month.', '30Minutes × 2times/Week/Month', '1', '2024-03-10'),
(23, 'monthly', '1hrs', '140', NULL, 'Enroll maximum 1Hour class-time over a week in the current month.', '45Minutes + 15Minutes Class/Week/Month', '1', '2024-03-10'),
(24, 'quarterly', '1hrs', '378', NULL, 'Enroll maximum 1Hour class-time over a week for next three months', '15Minutes × 4times/Week/3Months', '1', '2024-03-10'),
(25, 'quarterly', '1hrs', '378', NULL, 'Enroll maximum 1Hour class-time over a week for next three months', '30Minutes × 2times/Week/3Months', '1', '2024-03-10'),
(26, 'quarterly', '1hrs', '378', NULL, 'Enroll maximum 1Hour class-time over a week for next three months', '45Minutes + 15Minutes Class/Week/3Months', '1', '2024-03-10'),
(27, 'yearly', '1hrs', '1512', NULL, 'Enroll maximum 1Hour class-time over a week for next 12months', '15Minutes × 4times/Week/Year', '1', '2024-03-10'),
(28, 'yearly', '1hrs', '1512', NULL, 'Enroll maximum 1Hour class-time over a week for next 12months', '30Minutes × 2times/Week/Year', '1', '2024-03-10'),
(29, 'yearly', '1hrs', '1512', NULL, 'Enroll maximum 1Hour class-time over a week for next 12months', '45Minutes + 15Minutes Class/Week/Year', '1', '2024-03-10'),
(30, 'monthly', '1.5hrs', '179', NULL, 'Enroll maximum 1.5Hour class-time over a week in the current month.', '15Minutes × 6times/Week/Month', '1', '2024-03-10'),
(31, 'monthly', '1.5hrs', '179', NULL, 'Enroll maximum 1.5Hour class-time over a week in the current month.', '30Minutes × 3times/Week/Month', '1', '2024-03-10'),
(32, 'monthly', '1.5hrs', '179', NULL, 'Enroll maximum 1.5Hour class-time over a week in the current month.', '45Minutes × 2times Class/Week/Month', '1', '2024-03-10'),
(33, 'quarterly', '1.5hrs', '483', NULL, 'Enroll maximum 1.5Hour class-time over a week for next three months', '15Minutes × 6times/Week/3Months', '1', '2024-03-10'),
(34, 'quarterly', '1.5hrs', '483', NULL, 'Enroll maximum 1.5Hour class-time over a week for next three months', '30Minutes × 3times/Week/3Months', '1', '2024-03-10'),
(35, 'quarterly', '1.5hrs', '483', NULL, 'Enroll maximum 1.5Hour class-time over a week for next three months', '45Minutes × 2times Class/Week/3Months', '1', '2024-03-10'),
(36, 'yearly', '1.5hrs', '1620', NULL, 'Enroll maximum 1.5Hour class-time over a week for next 12months', '15Minutes × 6times/Week/Year', '1', '2024-03-10'),
(37, 'yearly', '1.5hrs', '1620', NULL, 'Enroll maximum 1.5Hour class-time over a week for next 12months', '30Minutes × 3times/Week/Year', '1', '2024-03-10'),
(38, 'yearly', '1.5hrs', '1620', NULL, 'Enroll maximum 1.5Hour class-time over a week for next 12months', '45Minutes × 2times Class/Week/Year', '1', '2024-03-10'),
(39, 'monthly', '2hrs', '198', NULL, 'Enroll maximum 2Hour class-time over a week in the current month.', '15Minutes × 8times/Week/Month', '1', '2024-03-10'),
(40, 'monthly', '2hrs', '198', NULL, 'Enroll maximum 2Hour class-time over a week in the current month.', '30Minutes × 4times/Week/Month', '1', '2024-03-10'),
(41, 'monthly', '2hrs', '198', NULL, 'Enroll maximum 2Hour class-time over a week in the current month.', '45Minutes × 2times + 30Minutes Class/Week/Month', '1', '2024-03-10'),
(42, 'quarterly', '2hrs', '534', NULL, 'Enroll maximum 2Hour class-time over a week for next three months', '15Minutes × 8times/Week/3Months', '1', '2024-03-10'),
(43, 'quarterly', '2hrs', '534', NULL, 'Enroll maximum 2Hour class-time over a week for next three months', '30Minutes × 4times/Week/3Months', '1', '2024-03-10'),
(44, 'quarterly', '2hrs', '534', NULL, 'Enroll maximum 2Hour class-time over a week for next three months', '45Minutes × 2times + 30Minutes Class/Week/3Months', '1', '2024-03-10'),
(45, 'yearly', '2hrs', '1776', NULL, 'Enroll maximum 2Hour class-time over a week for next 12months', '15Minutes × 8times/Week/Year', '1', '2024-03-10'),
(46, 'yearly', '2hrs', '1776', NULL, 'Enroll maximum 2Hour class-time over a week for next 12months', '30Minutes × 4times/Week/Year', '1', '2024-03-10'),
(47, 'yearly', '2hrs', '1776', NULL, 'Enroll maximum 2Hour class-time over a week for next 12months', '45Minutes × 2times + 30Minutes Class/Week/Year', '1', '2024-03-10'),
(48, 'monthly', '5hrs', '390', NULL, 'Enroll maximum 5Hour class-time over a week in the current month.', '15Minutes × 20times/Week/Month', '1', '2024-03-10'),
(49, 'monthly', '5hrs', '390', NULL, 'Enroll maximum 5Hour class-time over a week in the current month.', '30Minutes × 10times/Week/Month', '1', '2024-03-10'),
(50, 'monthly', '5hrs', '390', NULL, 'Enroll maximum 5Hour class-time over a week in the current month.', '45Minutes × 6times + 30Minutes Class/Week/Month', '1', '2024-03-10'),
(51, 'quarterly', '5hrs', '1053', NULL, 'Enroll maximum 5Hour class-time over a week for next three months', '15Minutes × 20times/Week/3Months', '1', '2024-03-10'),
(52, 'quarterly', '5hrs', '1053', NULL, 'Enroll maximum 5Hour class-time over a week for next three months', '30Minutes × 10times/Week/3Months', '1', '2024-03-10'),
(53, 'quarterly', '5hrs', '1053', NULL, 'Enroll maximum 5Hour class-time over a week for next three months', '45Minutes × 6times + 30Minutes Class/Week/3Months', '1', '2024-03-10'),
(54, 'yearly', '5hrs', '3492', NULL, 'Enroll maximum 5Hour class-time over a week for next 12months', '15Minutes × 20times/Week/Year', '1', '2024-03-10'),
(55, 'yearly', '5hrs', '3492', NULL, 'Enroll maximum 5Hour class-time over a week for next 12months', '30Minutes × 10times/Week/Year', '1', '2024-03-10'),
(56, 'yearly', '5hrs', '3492', NULL, 'Enroll maximum 5Hour class-time over a week for next 12months', '45Minutes × 6times + 30Minutes Class/Week/Year', '1', '2024-03-10');

-- --------------------------------------------------------

--
-- Table structure for table `qualifications`
--

CREATE TABLE `qualifications` (
  `sno` int(111) NOT NULL,
  `user_id` varchar(200) NOT NULL,
  `major` text NOT NULL,
  `university` text NOT NULL,
  `starting_year` text NOT NULL,
  `ending_year` text NOT NULL,
  `updated_at` date NOT NULL DEFAULT current_timestamp(),
  `created_at` date NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `qualifications`
--

INSERT INTO `qualifications` (`sno`, `user_id`, `major`, `university`, `starting_year`, `ending_year`, `updated_at`, `created_at`) VALUES
(2, '92586025', 'Physics', 'MBSTU', '2015', '2018', '2024-02-01', '2024-02-01'),
(3, '92586025', 'CSE', 'BUET', '2012', '2018', '2024-02-01', '2024-02-01');

-- --------------------------------------------------------

--
-- Table structure for table `reviews`
--

CREATE TABLE `reviews` (
  `sno` int(111) NOT NULL,
  `user_id` varchar(200) NOT NULL,
  `review_by` varchar(200) NOT NULL,
  `booking_id` varchar(200) NOT NULL,
  `tot_rating` varchar(200) NOT NULL,
  `badge_type` varchar(200) NOT NULL,
  `feedback` text NOT NULL,
  `updated_at` date NOT NULL DEFAULT current_timestamp(),
  `created_at` date NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `reviews`
--

INSERT INTO `reviews` (`sno`, `user_id`, `review_by`, `booking_id`, `tot_rating`, `badge_type`, `feedback`, `updated_at`, `created_at`) VALUES
(3, '92586025', '88887766', 'KPW52218', '5', 'Good listener', 'This was an amazing & mind blowing experience!', '2024-02-09', '2024-02-09'),
(4, '92586025', '88887766', 'PRW42135', '5', 'Good listener', 'Amazing experience!', '2024-02-09', '2024-02-09'),
(5, '92586025', '88887766', 'HBX36264', '5', 'Makes me laugh', 'he is a great tutor indeed...', '2024-03-05', '2024-03-05');

-- --------------------------------------------------------

--
-- Table structure for table `shedules`
--

CREATE TABLE `shedules` (
  `sno` int(111) NOT NULL,
  `shedule_token` varchar(200) DEFAULT NULL,
  `user_id` varchar(200) NOT NULL,
  `shedule_date` varchar(200) NOT NULL,
  `shift` varchar(200) NOT NULL,
  `type` varchar(200) NOT NULL,
  `lesson_time` varchar(200) NOT NULL,
  `title` text NOT NULL,
  `topic` varchar(200) NOT NULL,
  `booked_by` varchar(200) DEFAULT NULL,
  `meeting_status` varchar(200) NOT NULL DEFAULT 'pending',
  `updated_at` date NOT NULL DEFAULT current_timestamp(),
  `created_at` date NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `shedules`
--

INSERT INTO `shedules` (`sno`, `shedule_token`, `user_id`, `shedule_date`, `shift`, `type`, `lesson_time`, `title`, `topic`, `booked_by`, `meeting_status`, `updated_at`, `created_at`) VALUES
(1, 'MGQTDAICKF76676089', '92586025', '2024-03-11', '10:00PM', 'Private', '15', 'Schedule Approved Asked By UID: 47836174', 'Private', '47836174', 'pending', '2024-03-12', '2024-03-12'),
(2, 'TYGEAFZRKU21130757', '92586025', '2024-03-11', '10:00PM', 'Private', '15', 'Schedule Approved Asked By UID: 47836174', 'Private', '47836174', 'pending', '2024-03-13', '2024-03-13'),
(3, 'ZLQOYJMRXU31582770', '92586025', '2024-03-12', '9:00PM', 'Private', '15', 'Schedule Approved Asked By UID: 47836174', 'Private', '47836174', 'pending', '2024-03-13', '2024-03-13'),
(4, 'YABQKWPSGC44277928', '92586025', '2024-03-12', '9:00PM', 'Private', '15', 'Schedule Approved Asked By UID: 47836174', 'Private', '47836174', 'pending', '2024-03-13', '2024-03-13'),
(5, 'FQADYUZHLN71597494', '92586025', '2024-03-12', '10:00PM', 'Private', '15', 'Schedule Approved Asked By UID: 47836174', 'Private', '47836174', 'pending', '2024-03-13', '2024-03-13'),
(6, 'WOVHAKJLNM58453989', '92586025', '2024-03-15', '11:00AM', 'Private', '15', 'Schedule Approved Asked By UID: 47836174', 'Private', '47836174', 'pending', '2024-03-15', '2024-03-15'),
(7, 'ZMYBNXTVKP54459381', '92586025', '2024-03-15', '11:00AM', 'Private', '15', 'Schedule Approved Asked By UID: 47836174', 'Private', '47836174', 'pending', '2024-03-15', '2024-03-15'),
(8, 'MUTHNAWPEV80763922', '92586025', '2024-03-15', '3:00PM', 'Private', '45', 'Schedule Approved Asked By UID: 47836174', 'Private', '47836174', 'pending', '2024-03-15', '2024-03-15'),
(9, 'EABNWSUXGM18038282', '92586025', '2024-03-15', '4:00PM', 'Private', '15', 'Schedule Approved Asked By UID: 47836174', 'Private', '47836174', 'pending', '2024-03-15', '2024-03-15'),
(10, 'GFTEYSBIZQ77611127', '92586025', '2024-03-15', '5:00PM', 'Private', '15', 'Schedule Approved Asked By UID: 47836174', 'Private', '47836174', 'pending', '2024-03-15', '2024-03-15'),
(11, 'KVLERUPSOJ68687113', '92586025', '2024-03-15', '9:00PM', 'Private', '30', 'Schedule Approved Asked By UID: 47836174', 'Private', '47836174', 'pending', '2024-03-16', '2024-03-16'),
(12, 'UXLVZTIEBH41227801', '92586025', '2024-03-16', '5:00PM', 'Private', '15', 'Schedule Approved Asked By UID: 47836174', 'Private', '47836174', 'pending', '2024-03-16', '2024-03-16'),
(13, 'DJGBEQTPFS70804224', '92586025', '2024-03-16', '6:00PM', 'Private', '15', 'Schedule Approved Asked By UID: 47836174', 'Private', '47836174', 'pending', '2024-03-16', '2024-03-16'),
(14, 'YVLWMXICNA65751649', '92586025', '2024-03-17', '1:00PM', 'Private', '15', 'Schedule Approved Asked By UID: 47836174', 'Private', '47836174', 'pending', '2024-03-17', '2024-03-17');

-- --------------------------------------------------------

--
-- Table structure for table `shifts`
--

CREATE TABLE `shifts` (
  `sno` int(111) NOT NULL,
  `shift_time` varchar(200) NOT NULL,
  `shift_date` varchar(200) NOT NULL,
  `booked_by_tutors` varchar(200) NOT NULL DEFAULT '[]',
  `booked_by_students` varchar(200) NOT NULL DEFAULT '[]',
  `tot_tutor_books` varchar(200) NOT NULL DEFAULT '0',
  `tot_student_books` varchar(200) NOT NULL DEFAULT '0',
  `created_at` date NOT NULL DEFAULT current_timestamp(),
  `updated_at` date NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `shifts`
--

INSERT INTO `shifts` (`sno`, `shift_time`, `shift_date`, `booked_by_tutors`, `booked_by_students`, `tot_tutor_books`, `tot_student_books`, `created_at`, `updated_at`) VALUES
(1, '[\"10:00AM\",\"11:00AM\",\"8:00PM\",\"9:00PM\"]', '02/04/2024', '[\"92586025\"]', '[]', '1', '0', '2024-02-27', '2024-02-27'),
(2, '[\"7:00AM\",\"8:00AM\",\"10:00AM\",\"11:00AM\",\"12:00PM\",\"8:00PM\",\"9:00PM\",\"10:00PM\"]', '02/05/2024', '[]', '[]', '0', '0', '2024-02-27', '2024-02-27'),
(3, '[\"8:00AM\",\"9:00AM\",\"4:00PM\",\"5:00PM\",\"8:00PM\",\"11:00PM\"]', '02/06/2024', '[]', '[]', '0', '0', '2024-02-27', '2024-02-27'),
(4, '[\"1:00PM\",\"2:00PM\",\"6:00PM\",\"7:00PM\",\"8:00PM\",\"9:00PM\",\"10:00PM\"]', '02/07/2024', '[]', '[]', '0', '0', '2024-02-27', '2024-02-27'),
(5, '[\"7:00AM\",\"8:00AM\",\"9:00AM\",\"10:00AM\",\"11:00AM\",\"12:00PM\",\"1:00PM\",\"3:00PM\",\"4:00PM\",\"6:00PM\",\"7:00PM\",\"8:00PM\",\"9:00PM\",\"10:00PM\",\"11:00PM\"]', '02/08/2024', '[]', '[]', '0', '0', '2024-02-27', '2024-02-27'),
(6, '[\"12:00AM\",\"1:00AM\",\"2:00AM\",\"3:00AM\",\"4:00AM\",\"8:00PM\",\"10:00PM\",\"11:00PM\"]', '02/09/2024', '[]', '[]', '0', '0', '2024-02-27', '2024-02-27'),
(7, '[\"5:00AM\",\"6:00AM\",\"7:00AM\",\"8:00AM\",\"9:00AM\",\"10:00AM\",\"6:00PM\",\"7:00PM\",\"8:00PM\"]', '02/10/2024', '[\"92586025\"]', '[]', '1', '0', '2024-02-27', '2024-02-27'),
(8, '[\"8:00AM\",\"9:00AM\",\"10:00AM\",\"7:00PM\",\"8:00PM\",\"9:00PM\",\"10:00PM\"]', '02/22/2024', '[\"92586025\"]', '[]', '1', '0', '2024-02-27', '2024-02-27'),
(9, '[\"1:00PM\",\"2:00PM\",\"7:00PM\",\"8:00PM\",\"9:00PM\",\"10:00PM\"]', '02/23/2024', '[\"92586025\"]', '[]', '1', '0', '2024-02-27', '2024-02-27'),
(10, '[\"7:00AM\",\"8:00AM\",\"9:00AM\",\"10:00AM\",\"11:00AM\",\"5:00PM\",\"6:00PM\",\"7:00PM\",\"8:00PM\",\"9:00PM\",\"10:00PM\"]', '02/28/2024', '[\"92586025\"]', '[]', '1', '0', '2024-02-27', '2024-02-27'),
(11, '[\"7:00AM\",\"8:00AM\",\"9:00AM\",\"5:00PM\",\"6:00PM\",\"7:00PM\",\"8:00PM\",\"9:00PM\",\"10:00PM\",\"11:00PM\"]', '03/01/2024', '[\"92586025\",\"88004475\"]', '[]', '2', '0', '2024-03-01', '2024-03-01'),
(12, '[\"9:00AM\",\"12:00PM\",\"8:00PM\"]', '03/02/2024', '[\"92586025\"]', '[]', '1', '0', '2024-03-01', '2024-03-01'),
(13, '[\"7:00AM\",\"8:00AM\",\"9:00AM\",\"5:00PM\",\"6:00PM\",\"7:00PM\",\"8:00PM\",\"9:00PM\"]', '03/03/2024', '[\"92586025\",\"88004475\"]', '[]', '2', '0', '2024-03-03', '2024-03-03'),
(14, '[\"10:00AM\",\"11:00AM\",\"12:00PM\",\"7:00PM\",\"8:00PM\",\"9:00PM\"]', '03/04/2024', '[\"92586025\",\"88004475\"]', '[]', '2', '0', '2024-03-03', '2024-03-03'),
(15, '[\"7:00AM\",\"8:00AM\",\"9:00AM\",\"6:00PM\",\"7:00PM\",\"8:00PM\"]', '03/05/2024', '[\"88004475\",\"92586025\"]', '[]', '2', '0', '2024-03-03', '2024-03-03'),
(16, '[\"10:00AM\",\"11:00AM\",\"12:00PM\",\"7:00PM\",\"8:00PM\",\"9:00PM\",\"10:00PM\"]', '03/06/2024', '[\"92586025\"]', '[]', '1', '0', '2024-03-03', '2024-03-03'),
(17, '[\"2:00AM\",\"3:00AM\",\"6:00AM\",\"7:00AM\",\"8:00AM\",\"9:00AM\",\"10:00AM\",\"2:00PM\",\"3:00PM\",\"4:00PM\",\"5:00PM\",\"6:00PM\",\"7:00PM\",\"8:00PM\",\"9:00PM\",\"10:00PM\"]', '03/07/2024', '[\"92586025\",\"88004475\"]', '[]', '2', '0', '2024-03-03', '2024-03-03'),
(18, '[\"5:00PM\",\"6:00PM\",\"7:00PM\",\"8:00PM\",\"9:00PM\",\"10:00PM\"]', '03/08/2024', '[]', '[]', '0', '0', '2024-03-11', '2024-03-11'),
(19, '[\"7:00AM\",\"8:00AM\",\"9:00AM\",\"6:00PM\",\"7:00PM\",\"8:00PM\",\"9:00PM\",\"10:00PM\"]', '03/09/2024', '[]', '[]', '0', '0', '2024-03-11', '2024-03-11'),
(20, '[\"3:00PM\",\"4:00PM\",\"5:00PM\",\"6:00PM\",\"7:00PM\",\"8:00PM\",\"9:00PM\",\"10:00PM\"]', '03/10/2024', '[]', '[]', '0', '0', '2024-03-11', '2024-03-11'),
(21, '[\"11:00AM\",\"12:00PM\",\"4:00PM\",\"5:00PM\",\"6:00PM\",\"7:00PM\",\"8:00PM\",\"9:00PM\",\"10:00PM\"]', '03/11/2024', '[\"92586025\"]', '[]', '1', '0', '2024-03-11', '2024-03-11'),
(22, '[\"2:00PM\",\"3:00PM\",\"7:00PM\",\"8:00PM\",\"9:00PM\",\"10:00PM\"]', '03/12/2024', '[\"92586025\"]', '[]', '1', '0', '2024-03-11', '2024-03-11'),
(23, '[\"4:00PM\",\"5:00PM\",\"6:00PM\",\"7:00PM\",\"8:00PM\",\"9:00PM\",\"10:00PM\"]', '03/13/2024', '[\"92586025\"]', '[]', '1', '0', '2024-03-11', '2024-03-11'),
(24, '[\"7:00AM\",\"8:00AM\",\"9:00AM\",\"10:00AM\",\"4:00PM\",\"5:00PM\",\"6:00PM\",\"7:00PM\",\"8:00PM\",\"9:00PM\",\"10:00PM\"]', '03/14/2024', '[\"92586025\"]', '[]', '1', '0', '2024-03-11', '2024-03-11'),
(25, '[\"5:00AM\",\"6:00AM\",\"7:00AM\",\"8:00AM\",\"9:00AM\",\"10:00AM\",\"11:00AM\",\"12:00PM\",\"1:00PM\",\"2:00PM\",\"3:00PM\",\"4:00PM\",\"5:00PM\",\"6:00PM\",\"7:00PM\",\"8:00PM\",\"9:00PM\",\"10:00PM\",\"11:00PM\"]', '03/15/2024', '[\"92586025\"]', '[]', '1', '0', '2024-03-15', '2024-03-15'),
(26, '[\"7:00AM\",\"8:00AM\",\"9:00AM\",\"10:00AM\",\"11:00AM\",\"12:00PM\",\"1:00PM\",\"2:00PM\",\"3:00PM\",\"4:00PM\",\"5:00PM\",\"6:00PM\",\"7:00PM\",\"8:00PM\",\"9:00PM\",\"10:00PM\",\"11:00PM\"]', '03/16/2024', '[\"92586025\"]', '[]', '1', '0', '2024-03-16', '2024-03-16'),
(27, '[\"8:00AM\",\"9:00AM\",\"10:00AM\",\"11:00AM\",\"12:00PM\",\"1:00PM\",\"2:00PM\",\"3:00PM\",\"4:00PM\",\"5:00PM\",\"6:00PM\",\"7:00PM\",\"8:00PM\",\"9:00PM\",\"10:00PM\",\"11:00PM\"]', '03/17/2024', '[\"92586025\"]', '[]', '1', '0', '2024-03-17', '2024-03-17');

-- --------------------------------------------------------

--
-- Table structure for table `siteinfos`
--

CREATE TABLE `siteinfos` (
  `id` int(111) NOT NULL,
  `sitelogo` text NOT NULL,
  `siteicon` text NOT NULL,
  `main_sitename` text DEFAULT NULL,
  `brand_location` text DEFAULT NULL,
  `facebook` text DEFAULT NULL,
  `linkedin` text DEFAULT NULL,
  `whatsapp` text DEFAULT NULL,
  `email` text DEFAULT NULL,
  `instagram` text DEFAULT NULL,
  `youtube` text DEFAULT NULL,
  `phone` text DEFAULT NULL,
  `tweeter` text DEFAULT NULL,
  `santodomingo` text DEFAULT NULL,
  `saintanthony` text DEFAULT NULL,
  `icry` text DEFAULT NULL,
  `carobtree` text DEFAULT NULL,
  `cauquenes` text DEFAULT NULL,
  `per_class_amount` varchar(200) DEFAULT NULL,
  `PAYPAL_CLIENT_ID` text DEFAULT NULL,
  `PAYPAL_SECRET` text DEFAULT NULL,
  `PAYPAL_CURRENCY` text DEFAULT NULL,
  `PAYPAL_MODE` text DEFAULT NULL,
  `created_at` date NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `siteinfos`
--

INSERT INTO `siteinfos` (`id`, `sitelogo`, `siteicon`, `main_sitename`, `brand_location`, `facebook`, `linkedin`, `whatsapp`, `email`, `instagram`, `youtube`, `phone`, `tweeter`, `santodomingo`, `saintanthony`, `icry`, `carobtree`, `cauquenes`, `per_class_amount`, `PAYPAL_CLIENT_ID`, `PAYPAL_SECRET`, `PAYPAL_CURRENCY`, `PAYPAL_MODE`, `created_at`) VALUES
(1, '/website/sitelogo/7c4bf50b715509a963ce81b168ca674b.png', '/website/siteicon/d40d35b3063c11244fbf38e9b55074be.png', 'OZIMO', 'Apt. 421 820 Hudson Shoals,\r\nNorth Ervin, VA 74176-4529', 'http://facebook.com/ozimooo', 'http://linkedin.com/ozimo', '+094234323243', 'coderash7867@gmail.com', 'http://instagram.com/ozimo', 'http://youtube.com/ozimo', '+094234323243', 'http://twitter.com/ozimo', 'lorem', 'lorem', 'lorem', 'lorem', 'lorem', '0.19', 'Aasw5FfmuHKGNQ8TACIfLbpSsQeEDWBZu5ppUclCgnk9_hE2fQ6tq-Wgl5iSwOPD6Bifd16ESq2o32FP', 'ELO6YFYkd04Lr89trRU5hI_iNkkRx4DwCI0uinn4eDmjNE8_OU6g3dNwmW-w-nozZpvF7ZKnRMU33Ifm', 'EUR', 'sandbox', '2024-02-09');

-- --------------------------------------------------------

--
-- Table structure for table `tutor_shifts`
--

CREATE TABLE `tutor_shifts` (
  `sno` int(111) NOT NULL,
  `shift_time` text NOT NULL,
  `shift_date` varchar(200) NOT NULL,
  `tutorid` varchar(200) NOT NULL,
  `created_at` date NOT NULL DEFAULT current_timestamp(),
  `updated_at` date NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tutor_shifts`
--

INSERT INTO `tutor_shifts` (`sno`, `shift_time`, `shift_date`, `tutorid`, `created_at`, `updated_at`) VALUES
(1, '[\"7:00AM\",\"8:00AM\",\"5:00PM\",\"6:00PM\",\"9:00PM\",\"10:00PM\"]', '02/28/2024', '92586025', '2024-02-28', '2024-02-28'),
(2, '[\"1:00PM\",\"2:00PM\",\"9:00PM\",\"10:00PM\"]', '02/23/2024', '92586025', '2024-02-28', '2024-02-28'),
(3, '[\"10:00AM\",\"11:00AM\"]', '02/04/2024', '92586025', '2024-02-28', '2024-02-28'),
(4, '[\"5:00AM\",\"6:00AM\",\"7:00AM\",\"8:00AM\"]', '02/10/2024', '92586025', '2024-02-28', '2024-02-28'),
(5, '[\"8:00AM\",\"9:00AM\"]', '02/22/2024', '92586025', '2024-02-28', '2024-02-28'),
(6, '[\"7:00AM\",\"8:00AM\",\"9:00AM\",\"6:00PM\",\"7:00PM\",\"8:00PM\",\"9:00PM\"]', '03/01/2024', '92586025', '2024-03-01', '2024-03-01'),
(7, '[\"9:00AM\",\"12:00PM\",\"8:00PM\"]', '03/02/2024', '92586025', '2024-03-01', '2024-03-01'),
(8, '[\"5:00PM\",\"6:00PM\",\"7:00PM\",\"8:00PM\",\"9:00PM\"]', '03/03/2024', '92586025', '2024-03-03', '2024-03-03'),
(9, '[\"10:00AM\",\"11:00AM\",\"12:00PM\",\"8:00PM\"]', '03/04/2024', '92586025', '2024-03-03', '2024-03-03'),
(10, '[\"11:00AM\",\"12:00PM\",\"9:00PM\",\"10:00PM\"]', '03/06/2024', '92586025', '2024-03-03', '2024-03-03'),
(11, '[\"4:00PM\",\"5:00PM\",\"7:00PM\",\"8:00PM\",\"9:00PM\"]', '03/07/2024', '92586025', '2024-03-03', '2024-03-03'),
(12, '[\"7:00AM\",\"8:00AM\",\"9:00AM\",\"7:00PM\",\"8:00PM\"]', '03/05/2024', '88004475', '2024-03-03', '2024-03-03'),
(13, '[\"7:00AM\",\"8:00AM\",\"9:00AM\",\"7:00PM\",\"8:00PM\"]', '03/07/2024', '88004475', '2024-03-03', '2024-03-03'),
(14, '[\"7:00PM\",\"8:00PM\",\"9:00PM\"]', '03/04/2024', '88004475', '2024-03-03', '2024-03-03'),
(15, '[\"7:00PM\",\"8:00PM\",\"9:00PM\"]', '03/03/2024', '88004475', '2024-03-03', '2024-03-03'),
(16, '[\"7:00PM\",\"8:00PM\",\"9:00PM\",\"10:00PM\"]', '03/01/2024', '88004475', '2024-03-03', '2024-03-03'),
(17, '[\"7:00AM\",\"8:00AM\",\"7:00PM\",\"8:00PM\"]', '03/05/2024', '92586025', '2024-03-05', '2024-03-05'),
(18, '[\"11:00AM\",\"12:00PM\",\"4:00PM\",\"5:00PM\",\"6:00PM\",\"8:00PM\",\"9:00PM\",\"10:00PM\"]', '03/11/2024', '92586025', '2024-03-11', '2024-03-11'),
(19, '[\"7:00PM\",\"8:00PM\",\"9:00PM\",\"10:00PM\"]', '03/12/2024', '92586025', '2024-03-11', '2024-03-11'),
(20, '[\"5:00PM\",\"6:00PM\",\"7:00PM\",\"8:00PM\"]', '03/13/2024', '92586025', '2024-03-11', '2024-03-11'),
(21, '[\"7:00AM\",\"8:00AM\",\"9:00AM\",\"7:00PM\",\"8:00PM\",\"9:00PM\"]', '03/14/2024', '92586025', '2024-03-11', '2024-03-11'),
(22, '[\"11:00AM\",\"12:00PM\",\"1:00PM\",\"2:00PM\",\"3:00PM\",\"4:00PM\",\"5:00PM\",\"6:00PM\",\"7:00PM\",\"8:00PM\",\"9:00PM\",\"10:00PM\"]', '03/15/2024', '92586025', '2024-03-15', '2024-03-15'),
(23, '[\"5:00PM\",\"6:00PM\",\"7:00PM\",\"8:00PM\",\"9:00PM\",\"10:00PM\",\"11:00PM\"]', '03/16/2024', '92586025', '2024-03-16', '2024-03-16'),
(24, '[\"11:00AM\",\"12:00PM\",\"1:00PM\",\"2:00PM\",\"3:00PM\",\"4:00PM\",\"6:00PM\",\"7:00PM\",\"8:00PM\",\"9:00PM\",\"10:00PM\",\"11:00PM\"]', '03/17/2024', '92586025', '2024-03-17', '2024-03-17');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `sno` int(111) NOT NULL,
  `id_check` varchar(10) NOT NULL,
  `user_type` varchar(200) DEFAULT NULL,
  `fname` text DEFAULT NULL,
  `lname` text DEFAULT NULL,
  `addr1` text DEFAULT NULL,
  `addr2` text DEFAULT NULL,
  `country` text DEFAULT NULL,
  `language` text DEFAULT NULL,
  `time_zone` text DEFAULT NULL,
  `city` text DEFAULT NULL,
  `state` text DEFAULT NULL,
  `zip_code` text DEFAULT NULL,
  `about` text DEFAULT NULL,
  `req_lang_level` text DEFAULT NULL,
  `req_learn_goal` text DEFAULT NULL,
  `req_topic` text DEFAULT NULL,
  `phone_number` text DEFAULT NULL,
  `certificate` text DEFAULT NULL,
  `certificate_time` text DEFAULT NULL,
  `certificate_from` text DEFAULT NULL,
  `intro_video` text DEFAULT NULL,
  `demo_video` text DEFAULT NULL,
  `course_title` text DEFAULT NULL,
  `course_desc` text DEFAULT NULL,
  `thumbnail_image` text DEFAULT NULL,
  `pdf_file` text DEFAULT NULL,
  `user_image` text DEFAULT NULL,
  `tot_rating` varchar(10) DEFAULT NULL,
  `notification_status` varchar(200) DEFAULT '["email","phone"]',
  `online_status` varchar(200) DEFAULT 'online',
  `reviews_status` varchar(200) DEFAULT 'yes',
  `badge_status` varchar(200) DEFAULT 'yes',
  `shift_time` text DEFAULT '[]',
  `email` text NOT NULL,
  `otp` text DEFAULT NULL,
  `password` text NOT NULL,
  `paypal_username` text DEFAULT NULL,
  `paypal_email` text DEFAULT NULL,
  `paypal_expires` text DEFAULT NULL,
  `last_activity` timestamp NOT NULL DEFAULT current_timestamp(),
  `approval` varchar(10) NOT NULL DEFAULT 'pending',
  `updated_at` text NOT NULL DEFAULT current_timestamp(),
  `created_at` date NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`sno`, `id_check`, `user_type`, `fname`, `lname`, `addr1`, `addr2`, `country`, `language`, `time_zone`, `city`, `state`, `zip_code`, `about`, `req_lang_level`, `req_learn_goal`, `req_topic`, `phone_number`, `certificate`, `certificate_time`, `certificate_from`, `intro_video`, `demo_video`, `course_title`, `course_desc`, `thumbnail_image`, `pdf_file`, `user_image`, `tot_rating`, `notification_status`, `online_status`, `reviews_status`, `badge_status`, `shift_time`, `email`, `otp`, `password`, `paypal_username`, `paypal_email`, `paypal_expires`, `last_activity`, `approval`, `updated_at`, `created_at`) VALUES
(1, '88887766', 'student', 'Robert', 'Daniel', 'Dhaka', 'Tangail', 'AD', 'en-gb', 'International', 'Dhaka', NULL, '1205', 'Myself Robert, i am trying to get myself fully prepared for the upcoming IELTS exam in the September. I need sufficient support from the tutors to let me introduce about the stuffs needed and a fullprof solution that helps me to get 7.5/8 in the IELTS examination.', '75', 'Thrive at university', 'IELTS', '4535345353534', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '/assets/userimages/1706944995_student.png', NULL, '[\"email\"]', 'online', 'yes', 'yes', '[]', 'robert@gmail.com', NULL, '$2y$10$97ZhGYm5ISVOx8kjq7m26e9NqCNvWVv53RuZcttAkz/4HsNkwW6Ry', NULL, NULL, NULL, '2024-03-04 07:49:04', 'pending', '2024-01-30 17:03:00', '2024-01-30'),
(2, '88004475', 'tutor', 'Walker', 'Lorem', 'Lorem', 'Lorem', NULL, NULL, NULL, 'Lorem', 'AS', 'Lorem', 'Lorem', NULL, NULL, NULL, NULL, 'Lorem', 'Lorem', 'Lorem', '/assets/userimages/1706625354_video (1080p).mp4', '/assets/userimages/1706625354_video (1080p).mp4', 'LoremLoremLorem', 'LoremLoremLoremLoremLorem', '/assets/userimages/1706625354_istockphoto-959584318-612x612.jpg', '/assets/userfiles/1706625354_Project Proposal.pdf', '/assets/userimages/1709462750_user.png', NULL, '[\"email\",\"phone\"]', 'online', 'yes', 'yes', '[]', 'tutor1@gmail.com', NULL, '$2y$12$F8oNcZPzzfJQGX4Deij.aOTXtE0K1g6ibGHJzdpg99FifatNsfDUe', NULL, NULL, NULL, '2024-05-29 01:18:24', 'pending', '2024-01-30 20:00:24', '2024-01-30'),
(3, '81249842', 'student', 'Hellena', 'Kabir', 'qwwqe', 'qweqweqwqew', 'AF', 'id', 'International', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '443243243242', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '/assets/userimages/1714935984_300-1.jpg', NULL, '[\"email\",\"phone\"]', 'online', 'yes', 'yes', '[]', 'roberted@gmail.com', NULL, '$2y$10$I7XO1dIY1.QT//ZBjTXey.Fu4xXDl6dEFqHwUyL1iAE1/1X/tWSrS', NULL, NULL, NULL, '2024-03-04 07:49:04', 'pending', '2024-01-30 21:38:06', '2024-01-30'),
(4, '92586025', 'tutor', 'William', 'Piterson', 'Dhanmondi', 'Mirpur', 'BD', 'en-gb', 'International', 'Lorem', 'AF', '1222', 'The About Us page of your website is an essential source of information for all who want to know more about your business.\r\nAbout Us pages are where you showcase your history, what is unique about your work, your company’s values, and who you serve.\r\nThe design, written content, and visual or video elements together tell an important story about who you are and why you do it.', NULL, NULL, NULL, '12345678910', 'Lorem', '2005', 'Lorem', '/assets/userimages/1706768950_video (1080p).mp4', '/assets/userimages/1706768950_video (1080p).mp4', 'LoremLoremLoremLoremLorem', 'LoremLoremLoremLoremLoremLoremLorem', '/assets/userimages/1706684565_p90499807-highres-the-bmw-xm-label-red-64beeff2ccfab.jpg', '/assets/userfiles/1706684565_Project Proposal.pdf', '/assets/userimages/1706767978_teacher.png', NULL, '[\"email\",\"phone\"]', 'online', 'yes', 'yes', '[\"17:00\",\"19:00\"]', 'piterson@gmail.com', NULL, '$2y$10$7NGIzqRN.qniaV6eIkWsMujLwi63mDU87ofK7vXbHcah.lQ0VKasC', 'Piterson', 'piterson@gmail.com', '2025-02-28', '2024-05-29 01:19:00', 'approved', '2024-01-31 13:00:59', '2024-01-31'),
(5, '67713488', 'student', 'Robert', 'Bush', 'Lorem', 'Lorem', NULL, NULL, NULL, 'Lorem', NULL, '1222', 'LoremLoremLoremLoremLorem', '75', 'Thrive at university', 'IELTS', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '[\"email\",\"phone\"]', 'online', 'yes', 'yes', '[]', 'student1@gmail.com', NULL, '$2y$10$zIM7fDkUrdhUGBnecAO6r.DD8mkJcAN5CZJawivf2wj9UKImpU79u', NULL, NULL, NULL, '2024-03-04 07:49:04', 'pending', '2024-01-31 13:04:53', '2024-01-31'),
(8, '31324564', 'student', 'Gayle', 'Otamiyo', 'jibrish', 'jibrish2', NULL, NULL, NULL, 'JIBRISH', NULL, '1205', 'jibrish jibrish jibrish jibrish jibrish jibrish jibrish jibrish jibrish jibrish jibrish jibrish jibrish jibrish jibrish jibrish jibrish jibrish jibrish jibrish jibrish jibrish jibrish jibrish jibrish jibrish jibrish jibrish jibrish jibrish jibrish jibrish jibrish jibrish jibrish jibrish jibrish jibrish jibrish jibrish jibrish jibrish jibrish jibrish jibrish jibrish jibrish jibrish jibrish jibrish jibrish jibrish jibrish jibrish jibrish jibrish jibrish jibrish jibrish jibrish jibrish jibrish', '50', 'Just for fun', 'Technology', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '/assets/userimages/1714936863_chef.jpg', NULL, '[\"email\",\"phone\"]', 'online', 'yes', 'yes', '[]', 'gyle@gmail.com', NULL, '$2y$10$lbnr7VWQ.zCuoUHw416VLuk3jIqI.eAGSy.xOnXl8rRBC3ll7UjXO', NULL, NULL, NULL, '2024-03-08 07:51:42', 'pending', '2024-03-08 13:51:42', '2024-03-08'),
(9, '47836174', 'kids', 'Chris', 'Walks', 'Demo name 1', 'demo name 2', 'DZ', 'en-gb', 'UTC', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '+43242424', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '/assets/userimages/1710240168_istockphoto-1457991543-2048x2048.jpg', NULL, '[\"email\",\"phone\"]', 'offline', 'yes', 'yes', '[]', 'parent1@gmail.com', NULL, '$2y$10$UqROXrOye/uGldYmQDBCguFvI2pVqMUAND9ViwJXz0MiPnZee2Jpy', NULL, NULL, NULL, '2024-03-08 08:06:40', 'pending', '2024-03-08 14:06:40', '2024-03-08'),
(10, '64345665', 'tutor', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '/assets/userimages/1716834599_300-2.jpg', NULL, '[\"email\",\"phone\"]', 'online', 'yes', 'yes', '[]', 'programmer.emad7867@gmail.com', NULL, '$2y$10$SrdGZEeoy1x7cZ6Cx7yHMudEdcvjZ12eJu845iZiFJMhBkDK7hYZ2', NULL, NULL, NULL, '2024-05-28 00:52:23', 'pending', '2024-05-28 00:23:15', '2024-05-28'),
(11, '87087013', 'tutor', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '[\"email\",\"phone\"]', 'online', 'yes', 'yes', '[]', 'perkinson@gmail.com', NULL, '$2y$10$aEskU8lEFu4vR2jEdwzSX.iaIfkCIINHxbZ86RIcQQhXoE7RH3NWG', NULL, NULL, NULL, '2024-05-29 06:01:03', 'pending', '2024-05-29 12:01:03', '2024-05-29');

-- --------------------------------------------------------

--
-- Table structure for table `withdraw_amounts`
--

CREATE TABLE `withdraw_amounts` (
  `sno` int(111) NOT NULL,
  `user_id` varchar(200) NOT NULL,
  `amount` varchar(200) NOT NULL,
  `total_earning` varchar(200) DEFAULT NULL,
  `currency` varchar(200) NOT NULL,
  `status` varchar(200) NOT NULL DEFAULT 'pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `withdraw_amounts`
--

INSERT INTO `withdraw_amounts` (`sno`, `user_id`, `amount`, `total_earning`, `currency`, `status`, `created_at`, `updated_at`) VALUES
(1, '92586025', '10', '80', 'USD', 'released', '2024-02-16 18:00:00', '2024-02-17 03:36:54'),
(2, '92586025', '80', '80', 'USD', 'pending', '2024-02-28 07:40:33', '2024-02-28 07:40:33');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`sno`);

--
-- Indexes for table `asking_shedules`
--
ALTER TABLE `asking_shedules`
  ADD PRIMARY KEY (`sno`);

--
-- Indexes for table `blocklist`
--
ALTER TABLE `blocklist`
  ADD PRIMARY KEY (`sno`);

--
-- Indexes for table `bookings`
--
ALTER TABLE `bookings`
  ADD PRIMARY KEY (`sno`);

--
-- Indexes for table `chats`
--
ALTER TABLE `chats`
  ADD PRIMARY KEY (`sno`);

--
-- Indexes for table `courses`
--
ALTER TABLE `courses`
  ADD PRIMARY KEY (`sno`);

--
-- Indexes for table `earning_stat`
--
ALTER TABLE `earning_stat`
  ADD PRIMARY KEY (`sno`);

--
-- Indexes for table `favourites`
--
ALTER TABLE `favourites`
  ADD PRIMARY KEY (`sno`);

--
-- Indexes for table `kids_profile`
--
ALTER TABLE `kids_profile`
  ADD PRIMARY KEY (`sno`);

--
-- Indexes for table `more_page_data`
--
ALTER TABLE `more_page_data`
  ADD PRIMARY KEY (`sno`);

--
-- Indexes for table `notifications`
--
ALTER TABLE `notifications`
  ADD PRIMARY KEY (`sno`);

--
-- Indexes for table `payments`
--
ALTER TABLE `payments`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `payment_plans`
--
ALTER TABLE `payment_plans`
  ADD PRIMARY KEY (`sno`);

--
-- Indexes for table `pptx_slides`
--
ALTER TABLE `pptx_slides`
  ADD PRIMARY KEY (`sno`);

--
-- Indexes for table `ppt_categories`
--
ALTER TABLE `ppt_categories`
  ADD PRIMARY KEY (`sno`);

--
-- Indexes for table `pricing_packages`
--
ALTER TABLE `pricing_packages`
  ADD PRIMARY KEY (`sno`);

--
-- Indexes for table `qualifications`
--
ALTER TABLE `qualifications`
  ADD PRIMARY KEY (`sno`);

--
-- Indexes for table `reviews`
--
ALTER TABLE `reviews`
  ADD PRIMARY KEY (`sno`);

--
-- Indexes for table `shedules`
--
ALTER TABLE `shedules`
  ADD PRIMARY KEY (`sno`);

--
-- Indexes for table `shifts`
--
ALTER TABLE `shifts`
  ADD PRIMARY KEY (`sno`);

--
-- Indexes for table `siteinfos`
--
ALTER TABLE `siteinfos`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tutor_shifts`
--
ALTER TABLE `tutor_shifts`
  ADD PRIMARY KEY (`sno`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`sno`);

--
-- Indexes for table `withdraw_amounts`
--
ALTER TABLE `withdraw_amounts`
  ADD PRIMARY KEY (`sno`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin`
--
ALTER TABLE `admin`
  MODIFY `sno` int(111) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `asking_shedules`
--
ALTER TABLE `asking_shedules`
  MODIFY `sno` int(111) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `blocklist`
--
ALTER TABLE `blocklist`
  MODIFY `sno` int(111) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `bookings`
--
ALTER TABLE `bookings`
  MODIFY `sno` int(111) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `chats`
--
ALTER TABLE `chats`
  MODIFY `sno` int(111) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=192;

--
-- AUTO_INCREMENT for table `courses`
--
ALTER TABLE `courses`
  MODIFY `sno` int(111) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `earning_stat`
--
ALTER TABLE `earning_stat`
  MODIFY `sno` int(111) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `favourites`
--
ALTER TABLE `favourites`
  MODIFY `sno` int(111) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `kids_profile`
--
ALTER TABLE `kids_profile`
  MODIFY `sno` int(111) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `more_page_data`
--
ALTER TABLE `more_page_data`
  MODIFY `sno` int(111) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `notifications`
--
ALTER TABLE `notifications`
  MODIFY `sno` int(111) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=55;

--
-- AUTO_INCREMENT for table `payments`
--
ALTER TABLE `payments`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `payment_plans`
--
ALTER TABLE `payment_plans`
  MODIFY `sno` int(111) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `pptx_slides`
--
ALTER TABLE `pptx_slides`
  MODIFY `sno` int(111) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `ppt_categories`
--
ALTER TABLE `ppt_categories`
  MODIFY `sno` int(111) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `pricing_packages`
--
ALTER TABLE `pricing_packages`
  MODIFY `sno` int(111) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=58;

--
-- AUTO_INCREMENT for table `qualifications`
--
ALTER TABLE `qualifications`
  MODIFY `sno` int(111) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `reviews`
--
ALTER TABLE `reviews`
  MODIFY `sno` int(111) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `shedules`
--
ALTER TABLE `shedules`
  MODIFY `sno` int(111) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `shifts`
--
ALTER TABLE `shifts`
  MODIFY `sno` int(111) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=28;

--
-- AUTO_INCREMENT for table `siteinfos`
--
ALTER TABLE `siteinfos`
  MODIFY `id` int(111) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `tutor_shifts`
--
ALTER TABLE `tutor_shifts`
  MODIFY `sno` int(111) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `sno` int(111) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `withdraw_amounts`
--
ALTER TABLE `withdraw_amounts`
  MODIFY `sno` int(111) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
