-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Nov 12, 2022 at 04:28 PM
-- Server version: 10.4.24-MariaDB
-- PHP Version: 8.1.6

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `the_wonderbee`
--

-- --------------------------------------------------------

--
-- Table structure for table `answers`
--

CREATE TABLE `answers` (
  `id` bigint(20) NOT NULL,
  `user_id` varchar(60) NOT NULL,
  `task_id` varchar(60) NOT NULL,
  `instruction_id` int(11) NOT NULL,
  `answer` text DEFAULT NULL,
  `date` datetime NOT NULL,
  `task_mark` tinyint(1) NOT NULL DEFAULT 0,
  `task_comment` varchar(1024) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `answers`
--

INSERT INTO `answers` (`id`, `user_id`, `task_id`, `instruction_id`, `answer`, `date`, `task_mark`, `task_comment`) VALUES
(33, 'sco.late', 'UbXRdWgjRwKALGEyU7EewpN8l5ApMxA1kADeqoJDux0Og7jnzYIFdULRs8ZB', 22, 'The Application was well developed', '2022-10-19 12:56:00', 1, ''),
(34, 'kumasi.j', 'KzdhOshidJIcx8rk5BOGjdSVqdQHFAmdXTvknztOI91WHPHlKqd74iGuyPqP', 23, '', '2022-10-27 09:17:25', 1, '');

-- --------------------------------------------------------

--
-- Table structure for table `attendance`
--

CREATE TABLE `attendance` (
  `id` int(11) NOT NULL,
  `user_id` varchar(255) NOT NULL,
  `date` date NOT NULL,
  `time_in` time NOT NULL,
  `status` int(1) NOT NULL,
  `time_out` time NOT NULL,
  `num_hr` double NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `attendance`
--

INSERT INTO `attendance` (`id`, `user_id`, `date`, `time_in`, `status`, `time_out`, `num_hr`) VALUES
(94, 'john.okello', '2022-10-05', '06:30:00', 1, '15:30:00', 7.2),
(95, 'john.okello', '2022-10-12', '07:30:00', 1, '15:30:00', 6.2166666666667),
(96, 'john.okello', '2022-10-15', '06:30:00', 1, '18:30:00', 10.25),
(97, 'emmanuel.bwire', '2022-10-05', '08:00:00', 1, '10:00:00', 1.1333333333333),
(106, 'sco.late', '2022-10-05', '14:15:00', 1, '23:15:00', 0.78333333333333),
(109, 'emmanuel.bwire', '2022-10-18', '10:13:16', 0, '21:00:00', 0.95),
(110, 'kumasi.j', '2022-10-27', '10:13:39', 0, '00:00:00', 0),
(111, 'john.okello', '2022-10-19', '01:00:00', 0, '21:00:00', 5.9833333333333),
(112, 'mary.wanju', '2022-10-19', '06:27:00', 1, '00:00:00', 1.4333333333333),
(113, 'emmanuel.bwire', '2022-10-18', '07:40:00', 1, '20:00:00', 0.21666666666667),
(114, 'emmanuel.bwire', '2022-11-08', '07:45:00', 1, '16:45:00', 0.033333333333333),
(115, 'mary.wanju', '2022-10-19', '10:54:00', 0, '20:00:00', 2.9333333333333),
(116, 'emmanuel.bwire', '2022-11-09', '10:01:22', 0, '00:00:00', 0),
(117, 'mary.wanju', '2022-11-09', '10:02:01', 0, '00:00:00', 0),
(118, 'sco.late', '2022-11-09', '13:47:48', 0, '00:00:00', 0),
(119, 'emmanuel.bwire', '2022-11-10', '10:45:59', 0, '00:00:00', 0),
(120, 'cynthia.aj', '2022-11-10', '10:48:02', 0, '00:00:00', 0),
(121, 'sco.late', '2022-11-10', '12:49:48', 0, '00:00:00', 0),
(124, 'emmanuel.bwire', '2022-11-11', '08:48:17', 0, '00:00:00', 0);

-- --------------------------------------------------------

--
-- Table structure for table `branchs`
--

CREATE TABLE `branchs` (
  `id` int(11) NOT NULL,
  `branch` varchar(30) NOT NULL,
  `branch_id` varchar(60) NOT NULL,
  `date` datetime NOT NULL,
  `user_id` varchar(60) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `branchs`
--

INSERT INTO `branchs` (`id`, `branch`, `branch_id`, `date`, `user_id`) VALUES
(10, 'Kisumu Branch', 'AfmCls4nFAP4tQtPlym9Ct8tQ3LqzMdzp2OzkyJuirl221DVhARL9grO6NV5', '2022-10-19 09:27:54', 'emmanuel.bwire'),
(11, 'Nairobi Branch', 'EZwjQEAmc2tz1TYag4zmH8cdMYAK5IgpBulm6Q05SGdMwqayBtaUbfDkyeXG', '2022-10-26 13:43:02', 'emmanuel.bwire');

-- --------------------------------------------------------

--
-- Table structure for table `cashadvance`
--

CREATE TABLE `cashadvance` (
  `id` int(11) NOT NULL,
  `date_advance` date NOT NULL,
  `user_id` varchar(15) NOT NULL,
  `amount` double NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `deductions`
--

CREATE TABLE `deductions` (
  `id` int(11) NOT NULL,
  `description` varchar(100) NOT NULL,
  `amount` double NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `deductions`
--

INSERT INTO `deductions` (`id`, `description`, `amount`) VALUES
(5, 'NHIF', 5),
(6, 'NSSF', 6),
(7, 'TAX', 9.8);

-- --------------------------------------------------------

--
-- Table structure for table `departments`
--

CREATE TABLE `departments` (
  `id` int(11) NOT NULL,
  `department` varchar(30) NOT NULL,
  `user_id` varchar(60) NOT NULL,
  `branch_id` varchar(60) NOT NULL,
  `department_id` varchar(60) NOT NULL,
  `date` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `departments`
--

INSERT INTO `departments` (`id`, `department`, `user_id`, `branch_id`, `department_id`, `date`) VALUES
(14, 'IT', 'mary.wanju', 'AfmCls4nFAP4tQtPlym9Ct8tQ3LqzMdzp2OzkyJuirl221DVhARL9grO6NV5', 'oWzgtlZ0KQ6o1PEAsGfUHtPUTC3tzvgGnE4Z4ZPTpeh7W29yTHQM6l1bxv4R', '2022-10-19 09:32:03'),
(15, 'IT', 'emmanuel.bwire', 'EZwjQEAmc2tz1TYag4zmH8cdMYAK5IgpBulm6Q05SGdMwqayBtaUbfDkyeXG', '2pUiCjZgx7JosoxLkPN4vpty0DL8Ud4OGFbbItMsUnWF2l8NTmWWWYFmOC8a', '2022-10-26 14:30:15'),
(16, 'Kitchen', 'emmanuel.bwire', 'EZwjQEAmc2tz1TYag4zmH8cdMYAK5IgpBulm6Q05SGdMwqayBtaUbfDkyeXG', '1ZF72WHkIggTanv4fwpASTDaGuL8fhtF9vpLvYKkiGq0SYWshJfcVD7P6BSP', '2022-10-26 14:30:32'),
(17, 'Human Resource', 'emmanuel.bwire', 'EZwjQEAmc2tz1TYag4zmH8cdMYAK5IgpBulm6Q05SGdMwqayBtaUbfDkyeXG', 'QHFpwOVb4665GZxci3BBddWeZmwyiPNUS4QgDiIviVnyy2b7SlgLMVA2P9XZ', '2022-10-26 14:30:52');

-- --------------------------------------------------------

--
-- Table structure for table `dept_employees`
--

CREATE TABLE `dept_employees` (
  `id` int(11) NOT NULL,
  `user_id` varchar(60) NOT NULL,
  `department_id` varchar(60) NOT NULL,
  `disabled` tinyint(1) NOT NULL,
  `date` datetime NOT NULL,
  `branch_id` varchar(60) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `dept_employees`
--

INSERT INTO `dept_employees` (`id`, `user_id`, `department_id`, `disabled`, `date`, `branch_id`) VALUES
(13, 'sco.late', 'oWzgtlZ0KQ6o1PEAsGfUHtPUTC3tzvgGnE4Z4ZPTpeh7W29yTHQM6l1bxv4R', 0, '2022-10-19 11:16:28', 'AfmCls4nFAP4tQtPlym9Ct8tQ3LqzMdzp2OzkyJuirl221DVhARL9grO6NV5'),
(14, 'melisa.wanjuhi', '2pUiCjZgx7JosoxLkPN4vpty0DL8Ud4OGFbbItMsUnWF2l8NTmWWWYFmOC8a', 0, '2022-10-26 14:33:06', 'EZwjQEAmc2tz1TYag4zmH8cdMYAK5IgpBulm6Q05SGdMwqayBtaUbfDkyeXG'),
(15, 'kumasi.j', '2pUiCjZgx7JosoxLkPN4vpty0DL8Ud4OGFbbItMsUnWF2l8NTmWWWYFmOC8a', 0, '2022-10-26 14:33:48', 'EZwjQEAmc2tz1TYag4zmH8cdMYAK5IgpBulm6Q05SGdMwqayBtaUbfDkyeXG'),
(16, 'brie.ny', '2pUiCjZgx7JosoxLkPN4vpty0DL8Ud4OGFbbItMsUnWF2l8NTmWWWYFmOC8a', 0, '2022-10-26 14:34:18', 'EZwjQEAmc2tz1TYag4zmH8cdMYAK5IgpBulm6Q05SGdMwqayBtaUbfDkyeXG'),
(17, 'sco.late', '1ZF72WHkIggTanv4fwpASTDaGuL8fhtF9vpLvYKkiGq0SYWshJfcVD7P6BSP', 0, '2022-11-10 11:05:11', 'EZwjQEAmc2tz1TYag4zmH8cdMYAK5IgpBulm6Q05SGdMwqayBtaUbfDkyeXG');

-- --------------------------------------------------------

--
-- Table structure for table `dept_leaves`
--

CREATE TABLE `dept_leaves` (
  `id` int(255) NOT NULL,
  `leave_id` varchar(255) NOT NULL,
  `branch_id` varchar(255) NOT NULL,
  `department_id` varchar(255) NOT NULL,
  `disabled` tinyint(1) NOT NULL,
  `date` datetime(6) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Table structure for table `dept_supervisors`
--

CREATE TABLE `dept_supervisors` (
  `id` int(11) NOT NULL,
  `user_id` varchar(60) NOT NULL,
  `department_id` varchar(60) NOT NULL,
  `disabled` tinyint(1) NOT NULL,
  `date` datetime NOT NULL,
  `branch_id` varchar(60) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `dept_supervisors`
--

INSERT INTO `dept_supervisors` (`id`, `user_id`, `department_id`, `disabled`, `date`, `branch_id`) VALUES
(5, 'mary.wanju', 'oWzgtlZ0KQ6o1PEAsGfUHtPUTC3tzvgGnE4Z4ZPTpeh7W29yTHQM6l1bxv4R', 0, '2022-10-19 09:49:47', 'AfmCls4nFAP4tQtPlym9Ct8tQ3LqzMdzp2OzkyJuirl221DVhARL9grO6NV5'),
(6, 'kevin.brune', '2pUiCjZgx7JosoxLkPN4vpty0DL8Ud4OGFbbItMsUnWF2l8NTmWWWYFmOC8a', 0, '2022-10-26 14:53:08', 'EZwjQEAmc2tz1TYag4zmH8cdMYAK5IgpBulm6Q05SGdMwqayBtaUbfDkyeXG'),
(7, 'mary.wanju', '1ZF72WHkIggTanv4fwpASTDaGuL8fhtF9vpLvYKkiGq0SYWshJfcVD7P6BSP', 0, '2022-11-10 11:05:26', 'EZwjQEAmc2tz1TYag4zmH8cdMYAK5IgpBulm6Q05SGdMwqayBtaUbfDkyeXG');

-- --------------------------------------------------------

--
-- Table structure for table `dept_tasks`
--

CREATE TABLE `dept_tasks` (
  `id` int(11) NOT NULL,
  `user_id` varchar(60) NOT NULL,
  `department_id` varchar(60) NOT NULL,
  `disabled` tinyint(1) NOT NULL,
  `task` varchar(100) NOT NULL,
  `task_id` varchar(60) NOT NULL,
  `date` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Table structure for table `leaves`
--

CREATE TABLE `leaves` (
  `id` int(255) NOT NULL,
  `fname` varchar(255) NOT NULL,
  `lname` varchar(255) NOT NULL,
  `user_id` varchar(255) NOT NULL,
  `leave_type` varchar(255) NOT NULL,
  `start_date` date NOT NULL,
  `end_date` date NOT NULL,
  `details` text NOT NULL,
  `email` varchar(255) NOT NULL,
  `phone` int(15) NOT NULL,
  `rank` varchar(15) NOT NULL,
  `status` varchar(10) NOT NULL DEFAULT 'unapproved',
  `branch_id` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `leaves`
--

INSERT INTO `leaves` (`id`, `fname`, `lname`, `user_id`, `leave_type`, `start_date`, `end_date`, `details`, `email`, `phone`, `rank`, `status`, `branch_id`) VALUES
(5, 'Sco', 'Late', 'sick', 'sick', '2022-11-24', '2023-01-27', 'Ill', 'scolate@yahoo.com', 799114746, 'employee', 'Approved', 'AfmCls4nFAP4tQtPlym9Ct8tQ3LqzMdzp2OzkyJuirl221DVhARL9grO6NV5'),
(6, 'Cynthia', 'AJ', 'vacation', 'vacation', '2022-11-25', '2023-01-27', 'Vacation', 'cynthia@gmail.com', 2147483647, 'employee', 'Approved', 'EZwjQEAmc2tz1TYag4zmH8cdMYAK5IgpBulm6Q05SGdMwqayBtaUbfDkyeXG');

-- --------------------------------------------------------

--
-- Table structure for table `overtime`
--

CREATE TABLE `overtime` (
  `id` int(11) NOT NULL,
  `user_id` varchar(15) NOT NULL,
  `hours` double NOT NULL,
  `rate` double NOT NULL,
  `date_overtime` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `overtime`
--

INSERT INTO `overtime` (`id`, `user_id`, `hours`, `rate`, `date_overtime`) VALUES
(9, 'john.okello', 2.3333333333333, 3, '2022-10-13');

-- --------------------------------------------------------

--
-- Table structure for table `position`
--

CREATE TABLE `position` (
  `id` varchar(11) NOT NULL,
  `description` varchar(150) NOT NULL,
  `rate` double NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `position`
--

INSERT INTO `position` (`id`, `description`, `rate`) VALUES
('admin', 'admin', 8),
('employee', 'employee', 5),
('reception', 'reception', 7),
('supervisor', 'supervisor', 6),
('super_admin', 'super_admin', 10);

-- --------------------------------------------------------

--
-- Table structure for table `schedules`
--

CREATE TABLE `schedules` (
  `id` int(11) NOT NULL,
  `time_in` time NOT NULL,
  `time_out` time NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `schedules`
--

INSERT INTO `schedules` (`id`, `time_in`, `time_out`) VALUES
(2, '08:00:00', '14:00:00');

-- --------------------------------------------------------

--
-- Table structure for table `taken_tasks`
--

CREATE TABLE `taken_tasks` (
  `id` bigint(20) NOT NULL,
  `user_id` varchar(60) NOT NULL,
  `task_id` varchar(60) NOT NULL,
  `submitted` tinyint(1) NOT NULL DEFAULT 0,
  `submitted_date` datetime DEFAULT NULL,
  `marked` tinyint(1) NOT NULL DEFAULT 0,
  `marked_by` varchar(60) DEFAULT NULL,
  `marked_date` datetime DEFAULT NULL,
  `score` tinyint(3) NOT NULL,
  `date` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `taken_tasks`
--

INSERT INTO `taken_tasks` (`id`, `user_id`, `task_id`, `submitted`, `submitted_date`, `marked`, `marked_by`, `marked_date`, `score`, `date`) VALUES
(8, 'sco.late', 'UbXRdWgjRwKALGEyU7EewpN8l5ApMxA1kADeqoJDux0Og7jnzYIFdULRs8ZB', 1, '2022-10-19 12:56:07', 1, 'mary.wanju', '2022-10-20 08:38:00', 100, '2022-10-19 12:56:00'),
(9, 'kumasi.j', 'KzdhOshidJIcx8rk5BOGjdSVqdQHFAmdXTvknztOI91WHPHlKqd74iGuyPqP', 1, '2022-10-27 09:17:48', 1, 'mary.admn', '2022-10-27 09:19:00', 100, '2022-10-27 09:17:25');

-- --------------------------------------------------------

--
-- Table structure for table `tasks`
--

CREATE TABLE `tasks` (
  `id` int(11) NOT NULL,
  `task_id` varchar(60) NOT NULL,
  `department_id` varchar(60) NOT NULL,
  `branch_id` varchar(60) NOT NULL,
  `user_id` varchar(60) NOT NULL,
  `task` varchar(100) NOT NULL,
  `description` varchar(2048) NOT NULL,
  `date` datetime NOT NULL,
  `disabled` tinyint(1) NOT NULL DEFAULT 1,
  `editable` tinyint(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `tasks`
--

INSERT INTO `tasks` (`id`, `task_id`, `department_id`, `branch_id`, `user_id`, `task`, `description`, `date`, `disabled`, `editable`) VALUES
(10, 'B47qqA9JZw5PnUXvFA4g2pWgpYJRqJtxIL8MDOkxULenD3NYkizV9gqhXSJZ', 'oWzgtlZ0KQ6o1PEAsGfUHtPUTC3tzvgGnE4Z4ZPTpeh7W29yTHQM6l1bxv4R', 'AfmCls4nFAP4tQtPlym9Ct8tQ3LqzMdzp2OzkyJuirl221DVhARL9grO6NV5', 'mary.wanju', 'Pen Test', 'You are supposed to engage in groups and perform a pen test for the organization', '2022-10-19 10:15:21', 1, 0),
(11, 'UbXRdWgjRwKALGEyU7EewpN8l5ApMxA1kADeqoJDux0Og7jnzYIFdULRs8ZB', 'oWzgtlZ0KQ6o1PEAsGfUHtPUTC3tzvgGnE4Z4ZPTpeh7W29yTHQM6l1bxv4R', 'AfmCls4nFAP4tQtPlym9Ct8tQ3LqzMdzp2OzkyJuirl221DVhARL9grO6NV5', 'mary.wanju', 'Dev', 'Develop an android app for scanning qr-codes', '2022-10-19 11:52:03', 0, 0),
(12, 'KzdhOshidJIcx8rk5BOGjdSVqdQHFAmdXTvknztOI91WHPHlKqd74iGuyPqP', '2pUiCjZgx7JosoxLkPN4vpty0DL8Ud4OGFbbItMsUnWF2l8NTmWWWYFmOC8a', 'EZwjQEAmc2tz1TYag4zmH8cdMYAK5IgpBulm6Q05SGdMwqayBtaUbfDkyeXG', 'mary.admn', 'Doing a recon on the available devices', 'You are to do a thourough recon on the devices available in the company and provide a full report', '2022-10-26 15:00:21', 0, 0);

-- --------------------------------------------------------

--
-- Table structure for table `tasks_instructions`
--

CREATE TABLE `tasks_instructions` (
  `id` int(11) NOT NULL,
  `task_id` varchar(60) NOT NULL,
  `instruction` text NOT NULL,
  `comment` varchar(1024) NOT NULL,
  `image` varchar(500) DEFAULT NULL,
  `instruction_type` varchar(10) NOT NULL,
  `correct_answer` text DEFAULT NULL,
  `choices` text DEFAULT NULL,
  `date` datetime NOT NULL,
  `user_id` varchar(60) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `tasks_instructions`
--

INSERT INTO `tasks_instructions` (`id`, `task_id`, `instruction`, `comment`, `image`, `instruction_type`, `correct_answer`, `choices`, `date`, `user_id`) VALUES
(22, 'UbXRdWgjRwKALGEyU7EewpN8l5ApMxA1kADeqoJDux0Og7jnzYIFdULRs8ZB', 'You are to use swift for the development of the application', 'To be submitted earlier as recoommended', 'uploads/1666176814_dell-4Ea0P4IsZ_4-unsplash.jpg', 'objective', 'Success', NULL, '2022-10-19 12:53:34', 'mary.wanju'),
(23, 'KzdhOshidJIcx8rk5BOGjdSVqdQHFAmdXTvknztOI91WHPHlKqd74iGuyPqP', 'Provide full detail of the information you collected.\r\nProvide recommendations for better systems if any.', 'Work in groups as assigned by your supervisor', 'uploads/1666789337_toa-heftiba-O3ymvT7Wf9U-unsplash.jpg', 'subjective', NULL, NULL, '2022-10-26 15:02:17', 'mary.admn');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `firstname` varchar(20) NOT NULL,
  `lastname` varchar(20) NOT NULL,
  `email` varchar(100) NOT NULL,
  `date` datetime NOT NULL,
  `user_id` varchar(60) NOT NULL,
  `gender` varchar(6) NOT NULL,
  `branch_id` varchar(60) NOT NULL,
  `rank` varchar(20) NOT NULL,
  `password` varchar(255) NOT NULL,
  `image` varchar(500) NOT NULL,
  `schedule_id` int(12) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `firstname`, `lastname`, `email`, `date`, `user_id`, `gender`, `branch_id`, `rank`, `password`, `image`, `schedule_id`) VALUES
(20, 'Emmanuel', 'Bwire', 'manu10@yahoo.com', '2022-10-18 13:41:18', 'emmanuel.bwire', 'Male', 'EZwjQEAmc2tz1TYag4zmH8cdMYAK5IgpBulm6Q05SGdMwqayBtaUbfDkyeXG', 'super_admin', '$2y$10$gflpXR6qWs74zF/8TvNbgOGm.Xia/2tniZ7UraDdhS/ZhBtu2/ZmK', 'uploads/1666164546_dell-4Ea0P4IsZ_4-unsplash.jpg', 2),
(28, 'Mary', 'Wanju', 'mary10@gmail.com', '2022-10-19 09:30:40', 'mary.wanju', 'female', 'AfmCls4nFAP4tQtPlym9Ct8tQ3LqzMdzp2OzkyJuirl221DVhARL9grO6NV5', 'supervisor', '$2y$10$mYRpK0JYL58HBq2JXwXZ3uXHTxVH32yD2tdLEVE2R/kBR7t.WBKi6', 'uploads/1666166382_dell-4Ea0P4IsZ_4-unsplash.jpg', 2),
(29, 'John', 'Okello', 'John@gmail.com', '2022-10-19 10:01:30', 'john.okello', 'male', 'AfmCls4nFAP4tQtPlym9Ct8tQ3LqzMdzp2OzkyJuirl221DVhARL9grO6NV5', 'employee', '$2y$10$CgqeuGUa0VEmisnNTo2S.evfANPEgR4zbsXiJY2skT00Mpt5JO0MS', 'uploads/1666783941_dell-4Ea0P4IsZ_4-unsplash.jpg', 2),
(30, 'Sco', 'Late', 'scolate@yahoo.com', '2022-10-19 10:57:37', 'sco.late', 'female', 'AfmCls4nFAP4tQtPlym9Ct8tQ3LqzMdzp2OzkyJuirl221DVhARL9grO6NV5', 'employee', '$2y$10$jgCggtU/BOBsmiEc3W0WxeskrqmYbdjOqqqi7D.S0D5zwnP5gKLMa', '', 2),
(31, 'manu', 'bwire', 'manu@yahoo.com', '2022-10-20 08:49:27', 'manu.bwire', 'male', 'AfmCls4nFAP4tQtPlym9Ct8tQ3LqzMdzp2OzkyJuirl221DVhARL9grO6NV5', 'admin', '$2y$10$xS6OzXQSdpyrnf31/Jr3CeTHThML5PDQoLlvnjj3e6uCBfOK3nKBa', 'uploads/1666248578_dell-4Ea0P4IsZ_4-unsplash.jpg', 2),
(32, 'Cynthia', 'AJ', 'cynthia@gmail.com', '2022-10-26 13:44:15', 'cynthia.aj', 'female', 'EZwjQEAmc2tz1TYag4zmH8cdMYAK5IgpBulm6Q05SGdMwqayBtaUbfDkyeXG', 'employee', '$2y$10$jxnpeIkSGXODGWxrXNYHHOQaYAdZJpkpdt6YG9.5ExNOTwgVaxkAO', '', 2),
(33, 'Derrick', 'G', 'derrick@yahoo.com', '2022-10-26 13:45:10', 'derrick.g', 'male', 'EZwjQEAmc2tz1TYag4zmH8cdMYAK5IgpBulm6Q05SGdMwqayBtaUbfDkyeXG', 'employee', '$2y$10$ock8VqSGPSGUVtEItXTKYOl40Ug3jBn4xA3AKfOH.KWL0WWUaFpIK', '', 2),
(34, 'John', 'Doe', 'john@email.com', '2022-10-26 13:45:48', 'john.doe', 'male', 'EZwjQEAmc2tz1TYag4zmH8cdMYAK5IgpBulm6Q05SGdMwqayBtaUbfDkyeXG', 'employee', '$2y$10$4DCDHr1dLoebO5TMqtGyneBy8WZbAnkgmpf1osVY3Zz/.4AI/mhN6', 'uploads/1666786403_wolfgang-hasselmann-FpmSLjo408E-unsplash.jpg', 2),
(35, 'Melisa', 'Wanjuhi', 'melisa@yahoo.com', '2022-10-26 13:46:21', 'melisa.wanjuhi', 'male', 'EZwjQEAmc2tz1TYag4zmH8cdMYAK5IgpBulm6Q05SGdMwqayBtaUbfDkyeXG', 'employee', '$2y$10$zQmIZ/Cux51yRAS.l8M6OujnuYhDBMvA.qGwfv35asU3mLdr4bgCC', '', 2),
(36, 'Brian', 'GR', 'brian@yahoo.com', '2022-10-26 13:46:50', 'brian.gr', 'male', 'EZwjQEAmc2tz1TYag4zmH8cdMYAK5IgpBulm6Q05SGdMwqayBtaUbfDkyeXG', 'employee', '$2y$10$s/dZjsqnfjp4y.AXSxGo/u1elJPC50JBkxKTuvBxFn4M/3QF9DYG6', '', 2),
(37, 'Nelsom', 'M', 'nelson@yahoo.com', '2022-10-26 13:49:11', 'nelsom.m', 'male', 'EZwjQEAmc2tz1TYag4zmH8cdMYAK5IgpBulm6Q05SGdMwqayBtaUbfDkyeXG', 'employee', '$2y$10$6OlFb5TxXuLWZLTuELwqI.M82n0QRgSblR3x5QGHi4cnJP1LxA38u', '', 2),
(38, 'Ken', 'K', 'kk@yahoo.com', '2022-10-26 13:49:51', 'ken.k', 'male', 'EZwjQEAmc2tz1TYag4zmH8cdMYAK5IgpBulm6Q05SGdMwqayBtaUbfDkyeXG', 'employee', '$2y$10$de2jjPEX.vLjIMGYCavrz.ncn010Ysf2BSpLj2U5EJAp.K3AqOQGS', '', 2),
(39, 'Mawewa', 'E', 'e@yahoo.com', '2022-10-26 13:50:27', 'mawewa.e', 'female', 'EZwjQEAmc2tz1TYag4zmH8cdMYAK5IgpBulm6Q05SGdMwqayBtaUbfDkyeXG', 'employee', '$2y$10$b6DrSQN28f9PTGrm8ugqqOTCyY0tnRHm/.jn73f1OZffs8M70CUJi', '', 2),
(40, 'linda', 'Lin', 'linda@yahoo.com', '2022-10-26 13:51:13', 'linda.lin', 'female', 'EZwjQEAmc2tz1TYag4zmH8cdMYAK5IgpBulm6Q05SGdMwqayBtaUbfDkyeXG', 'employee', '$2y$10$aAV3dBNxS.7Iuc2jXob4iurD5frF2p9JbjJ0w2E/ZXNh0YIQcGS4m', '', 2),
(41, 'seline', 'B', 'seline@yahoo.com', '2022-10-26 13:55:02', 'seline.b', 'female', 'EZwjQEAmc2tz1TYag4zmH8cdMYAK5IgpBulm6Q05SGdMwqayBtaUbfDkyeXG', 'employee', '$2y$10$xIuFMlGxHIIwWUC9K.297Ozq2Xzz6glgcVNDnPiZHanQ/dpN3mlG6', '', 2),
(42, 'Gabriel', 'V', 'gv@yahoo.com', '2022-10-26 13:55:24', 'gabriel.v', 'male', 'EZwjQEAmc2tz1TYag4zmH8cdMYAK5IgpBulm6Q05SGdMwqayBtaUbfDkyeXG', 'employee', '$2y$10$.v.81/OBuWsEjVQRSqTrCut3DxQUaAx34.Ej8RSbU.Aucu0SZrF0G', '', 2),
(43, 'brie', 'Ny', 'brie@yahoo.com', '2022-10-26 13:55:58', 'brie.ny', 'male', 'EZwjQEAmc2tz1TYag4zmH8cdMYAK5IgpBulm6Q05SGdMwqayBtaUbfDkyeXG', 'employee', '$2y$10$qjbUaYDdGB6anOILKHN6KuEM5lHAk9bATOK1KmpdOlVZALeI4UZs2', 'uploads/1666853013_toa-heftiba-O3ymvT7Wf9U-unsplash.jpg', 2),
(44, 'Kumasi', 'juma', 'j@yahoo.com', '2022-10-26 13:56:41', 'kumasi.j', 'male', 'EZwjQEAmc2tz1TYag4zmH8cdMYAK5IgpBulm6Q05SGdMwqayBtaUbfDkyeXG', 'employee', '$2y$10$Lc2/6CS6TtAMZsAir87Ig.LioWSRa98cd1mroDYFZfGj0or9fxIxq', 'uploads/1666852970_samsung-memory-hjRC0i0oJxg-unsplash.jpg', 2),
(45, 'Mary', 'Admn', 'maryAd@gmail.com', '2022-10-26 14:28:03', 'mary.admn', 'female', 'EZwjQEAmc2tz1TYag4zmH8cdMYAK5IgpBulm6Q05SGdMwqayBtaUbfDkyeXG', 'admin', '$2y$10$O9b4mw/jwURQGhnW/exJAu6ESKG6dcJah.1xmJ.KrK4CbEaJZca.y', 'uploads/1666787296_galina-nelyubova-eScfOot9njM-unsplash.jpg', 2),
(46, 'Maken', 'Clare', 'clare@yahoo.com', '2022-10-26 14:45:02', 'maken.clare', 'female', 'EZwjQEAmc2tz1TYag4zmH8cdMYAK5IgpBulm6Q05SGdMwqayBtaUbfDkyeXG', 'admin', '$2y$10$UnbY6TStgmw7dL6P.WybXOHemGldLTjeMlDgIA0ftMlLRRwozC42O', '', 2),
(47, 'kevin', 'Brune', 'kevinB@yahoo.com', '2022-10-26 14:50:11', 'kevin.brune', 'male', 'EZwjQEAmc2tz1TYag4zmH8cdMYAK5IgpBulm6Q05SGdMwqayBtaUbfDkyeXG', 'supervisor', '$2y$10$FEuykNUuI8U5NQrKIp9nWugjUFo1C6ilU3I0KxE7sbbwJu4jKqTT2', 'uploads/1666788624_toa-heftiba-O3ymvT7Wf9U-unsplash.jpg', 2);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `answers`
--
ALTER TABLE `answers`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `question_id` (`instruction_id`),
  ADD KEY `test_id` (`task_id`),
  ADD KEY `date` (`date`),
  ADD KEY `answer_mark` (`task_mark`);

--
-- Indexes for table `attendance`
--
ALTER TABLE `attendance`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `branchs`
--
ALTER TABLE `branchs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `school` (`branch`),
  ADD KEY `school_id` (`branch_id`),
  ADD KEY `date` (`date`),
  ADD KEY `user_url` (`user_id`);

--
-- Indexes for table `cashadvance`
--
ALTER TABLE `cashadvance`
  ADD PRIMARY KEY (`id`),
  ADD KEY `date_advance` (`date_advance`,`user_id`,`amount`);

--
-- Indexes for table `deductions`
--
ALTER TABLE `deductions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `description` (`description`,`amount`);

--
-- Indexes for table `departments`
--
ALTER TABLE `departments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `class` (`department`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `school_id` (`branch_id`),
  ADD KEY `date` (`date`),
  ADD KEY `class_id` (`department_id`);

--
-- Indexes for table `dept_employees`
--
ALTER TABLE `dept_employees`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `disabled` (`disabled`),
  ADD KEY `date` (`date`),
  ADD KEY `class_id` (`department_id`),
  ADD KEY `school_id` (`branch_id`);

--
-- Indexes for table `dept_leaves`
--
ALTER TABLE `dept_leaves`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`leave_id`,`branch_id`,`department_id`,`disabled`,`date`);

--
-- Indexes for table `dept_supervisors`
--
ALTER TABLE `dept_supervisors`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `disabled` (`disabled`),
  ADD KEY `date` (`date`),
  ADD KEY `class_id` (`department_id`),
  ADD KEY `school_id` (`branch_id`);

--
-- Indexes for table `dept_tasks`
--
ALTER TABLE `dept_tasks`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `test_id` (`task_id`),
  ADD KEY `date` (`date`),
  ADD KEY `disabled` (`disabled`),
  ADD KEY `test` (`task`),
  ADD KEY `class_id` (`department_id`);

--
-- Indexes for table `leaves`
--
ALTER TABLE `leaves`
  ADD PRIMARY KEY (`id`),
  ADD KEY `branch_id` (`branch_id`);

--
-- Indexes for table `overtime`
--
ALTER TABLE `overtime`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `employee_id` (`user_id`,`date_overtime`),
  ADD UNIQUE KEY `employee_id_2` (`user_id`,`date_overtime`),
  ADD KEY `hours` (`hours`,`rate`),
  ADD KEY `employee_id_3` (`user_id`,`date_overtime`);

--
-- Indexes for table `position`
--
ALTER TABLE `position`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `schedules`
--
ALTER TABLE `schedules`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `taken_tasks`
--
ALTER TABLE `taken_tasks`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `test_id` (`task_id`),
  ADD KEY `submitted` (`submitted`),
  ADD KEY `marked` (`marked`),
  ADD KEY `marked_by` (`marked_by`),
  ADD KEY `date` (`date`),
  ADD KEY `score` (`score`);

--
-- Indexes for table `tasks`
--
ALTER TABLE `tasks`
  ADD PRIMARY KEY (`id`),
  ADD KEY `test_id` (`task_id`),
  ADD KEY `school_id` (`branch_id`),
  ADD KEY `class_id` (`department_id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `test` (`task`),
  ADD KEY `date` (`date`),
  ADD KEY `disabled` (`disabled`),
  ADD KEY `editable` (`editable`);

--
-- Indexes for table `tasks_instructions`
--
ALTER TABLE `tasks_instructions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `test_id` (`task_id`),
  ADD KEY `test_type` (`instruction_type`),
  ADD KEY `date` (`date`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD KEY `firstname` (`firstname`),
  ADD KEY `lastname` (`lastname`),
  ADD KEY `date` (`date`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `school_id` (`branch_id`),
  ADD KEY `gender` (`gender`),
  ADD KEY `rank` (`rank`),
  ADD KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `answers`
--
ALTER TABLE `answers`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=35;

--
-- AUTO_INCREMENT for table `attendance`
--
ALTER TABLE `attendance`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=125;

--
-- AUTO_INCREMENT for table `branchs`
--
ALTER TABLE `branchs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `cashadvance`
--
ALTER TABLE `cashadvance`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `deductions`
--
ALTER TABLE `deductions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `departments`
--
ALTER TABLE `departments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `dept_employees`
--
ALTER TABLE `dept_employees`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT for table `dept_leaves`
--
ALTER TABLE `dept_leaves`
  MODIFY `id` int(255) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `dept_supervisors`
--
ALTER TABLE `dept_supervisors`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `dept_tasks`
--
ALTER TABLE `dept_tasks`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `leaves`
--
ALTER TABLE `leaves`
  MODIFY `id` int(255) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `overtime`
--
ALTER TABLE `overtime`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `schedules`
--
ALTER TABLE `schedules`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `taken_tasks`
--
ALTER TABLE `taken_tasks`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `tasks`
--
ALTER TABLE `tasks`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `tasks_instructions`
--
ALTER TABLE `tasks_instructions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=48;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
