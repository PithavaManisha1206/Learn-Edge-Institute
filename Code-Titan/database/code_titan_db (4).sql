-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jan 16, 2026 at 06:11 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `code_titan_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `admissions`
--

CREATE TABLE `admissions` (
  `id` int(11) NOT NULL,
  `inquiry_id` int(11) DEFAULT NULL,
  `student_id` int(11) DEFAULT NULL,
  `course_id` int(11) DEFAULT NULL,
  `batch_id` int(11) DEFAULT NULL,
  `admission_date` date DEFAULT NULL,
  `status` enum('confirmed','cancelled') DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admissions`
--

INSERT INTO `admissions` (`id`, `inquiry_id`, `student_id`, `course_id`, `batch_id`, `admission_date`, `status`) VALUES
(1, 1, 5, 1, 1, '2024-06-15', 'confirmed');

-- --------------------------------------------------------

--
-- Table structure for table `batches`
--

CREATE TABLE `batches` (
  `id` int(11) NOT NULL,
  `batch_name` varchar(100) DEFAULT NULL,
  `course_id` int(11) DEFAULT NULL,
  `start_time` time DEFAULT NULL,
  `end_time` time DEFAULT NULL,
  `capacity` int(11) DEFAULT NULL,
  `status` enum('active','inactive') DEFAULT 'active'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `batches`
--

INSERT INTO `batches` (`id`, `batch_name`, `course_id`, `start_time`, `end_time`, `capacity`, `status`) VALUES
(1, 'NEET Morning Batch', 1, '07:00:00', '10:00:00', 40, 'inactive'),
(2, 'JEE Evening Batch', 2, '16:00:00', '19:00:00', 35, 'active'),
(3, 'BCA Regular Batch', 3, '10:00:00', '13:00:00', 50, 'active'),
(7, 'B.Com Morning Batch', 6, '07:00:00', '10:00:00', 45, 'active'),
(8, 'BBA Evening Batch', 7, '16:00:00', '19:00:00', 50, 'active');

-- --------------------------------------------------------

--
-- Table structure for table `batch_students`
--

CREATE TABLE `batch_students` (
  `id` int(11) NOT NULL,
  `batch_id` int(11) DEFAULT NULL,
  `student_id` int(11) DEFAULT NULL,
  `joined_date` date DEFAULT NULL,
  `status` enum('active','removed') DEFAULT 'active'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `batch_students`
--

INSERT INTO `batch_students` (`id`, `batch_id`, `student_id`, `joined_date`, `status`) VALUES
(1, 1, 5, '2024-06-15', 'active');

-- --------------------------------------------------------

--
-- Table structure for table `blog`
--

CREATE TABLE `blog` (
  `bid` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `details` text NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `blog`
--

INSERT INTO `blog` (`bid`, `title`, `slug`, `details`, `image`, `created_at`) VALUES
(1, 'Introduction to PHP', 'introduction-to-php', 'PHP is a widely-used open-source server-side scripting language especially suited for web development.', 'php-intro.jpg', '2026-01-16 03:34:46'),
(2, 'MySQL Database Fundamentals', 'mysql-database-fundamentals', 'MySQL is a powerful relational database system used to store, manage, and retrieve data efficiently.', 'mysql-basics.png', '2026-01-16 03:37:22'),
(3, 'Modern Web Development Trends', 'modern-web-development-trends', 'Modern web development focuses on performance, security, mobile-first design, and AI integration.', 'web-development.jpg', '2026-01-16 03:42:34');

-- --------------------------------------------------------

--
-- Table structure for table `counselor_profiles`
--

CREATE TABLE `counselor_profiles` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `employee_code` varchar(50) DEFAULT NULL,
  `joining_date` date DEFAULT NULL,
  `experience_years` int(11) DEFAULT NULL,
  `qualification` varchar(100) DEFAULT NULL,
  `remarks` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `counselor_profiles`
--

INSERT INTO `counselor_profiles` (`id`, `user_id`, `employee_code`, `joining_date`, `experience_years`, `qualification`, `remarks`) VALUES
(1, 4, 'CNS001', '2023-04-01', 4, 'MBA', 'Good Skills'),
(4, 19, 'CNS002', '2024-03-09', 3, 'B.Tech', 'Excellent communication');

-- --------------------------------------------------------

--
-- Table structure for table `courses`
--

CREATE TABLE `courses` (
  `id` int(11) NOT NULL,
  `course_name` varchar(100) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `status` enum('active','inactive') DEFAULT 'active'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `courses`
--

INSERT INTO `courses` (`id`, `course_name`, `description`, `status`) VALUES
(1, 'NEET', 'Medical entrance exam coaching', 'active'),
(2, 'JEE', 'Engineering entrance exam coaching', 'active'),
(3, 'BCA', 'Bachelor of Computer Applications', 'active'),
(6, 'B.Com', 'Economics  exam coaching', 'active'),
(7, 'BBA', 'Business management  coaching', 'active');

-- --------------------------------------------------------

--
-- Table structure for table `demo_classes`
--

CREATE TABLE `demo_classes` (
  `id` int(11) NOT NULL,
  `inquiry_id` int(11) DEFAULT NULL,
  `batch_id` int(11) DEFAULT NULL,
  `faculty_id` int(11) DEFAULT NULL,
  `demo_date` date DEFAULT NULL,
  `attendance` enum('present','absent') DEFAULT NULL,
  `feedback` text DEFAULT NULL,
  `conversion_status` enum('yes','no') DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `demo_classes`
--

INSERT INTO `demo_classes` (`id`, `inquiry_id`, `batch_id`, `faculty_id`, `demo_date`, `attendance`, `feedback`, `conversion_status`) VALUES
(1, 1, 1, 2, '2024-06-10', 'present', 'Good understanding', 'yes'),
(2, 8, 7, 22, '2026-01-06', 'present', 'Student was interested and asked relevant questions', 'yes'),
(3, 4, 8, 21, '2026-01-07', 'present', 'Good interaction, needs follow-up', 'yes'),
(4, 3, 3, 20, '2026-01-08', 'absent', 'Student did not attend the demo', 'no'),
(5, 6, 1, 22, '2026-01-09', 'present', 'Highly satisfied with teaching methodology', 'yes');

-- --------------------------------------------------------

--
-- Table structure for table `faculty_attendance`
--

CREATE TABLE `faculty_attendance` (
  `id` int(11) NOT NULL,
  `faculty_id` int(11) DEFAULT NULL,
  `attendance_date` date DEFAULT NULL,
  `status` enum('present','absent','leave') DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `faculty_attendance`
--

INSERT INTO `faculty_attendance` (`id`, `faculty_id`, `attendance_date`, `status`) VALUES
(1, 2, '2024-07-01', 'present');

-- --------------------------------------------------------

--
-- Table structure for table `faculty_batch_subjects`
--

CREATE TABLE `faculty_batch_subjects` (
  `id` int(11) NOT NULL,
  `faculty_id` int(11) DEFAULT NULL,
  `batch_id` int(11) DEFAULT NULL,
  `subject_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `faculty_batch_subjects`
--

INSERT INTO `faculty_batch_subjects` (`id`, `faculty_id`, `batch_id`, `subject_id`) VALUES
(1, 1, 1, 1),
(2, 1, 1, 2),
(3, 2, 2, 3),
(4, 2, 3, 4);

-- --------------------------------------------------------

--
-- Table structure for table `faculty_profiles`
--

CREATE TABLE `faculty_profiles` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `employee_code` varchar(50) DEFAULT NULL,
  `joining_date` date DEFAULT NULL,
  `qualification` varchar(100) DEFAULT NULL,
  `experience_years` int(11) DEFAULT NULL,
  `specialization` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `faculty_profiles`
--

INSERT INTO `faculty_profiles` (`id`, `user_id`, `employee_code`, `joining_date`, `qualification`, `experience_years`, `specialization`) VALUES
(1, 2, 'FAC001', '2023-06-01', 'M.Sc Physics', 6, 'Physics'),
(2, 3, 'FAC002', '2022-05-15', 'M.Sc Chemistry', 5, 'Chemistry'),
(6, 20, 'FAC003', '2023-08-01', 'MCA', 4, 'Coding'),
(7, 21, 'FAC004', '2019-04-10', 'MCA', 6, 'Cyber Security'),
(8, 22, 'FCA005', '2023-01-05', 'B.Tech', 3, 'Computer Engineer');

-- --------------------------------------------------------

--
-- Table structure for table `fee_installments`
--

CREATE TABLE `fee_installments` (
  `id` int(11) NOT NULL,
  `student_id` int(11) DEFAULT NULL,
  `amount` decimal(10,2) DEFAULT NULL,
  `due_date` date DEFAULT NULL,
  `status` enum('paid','pending') DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `fee_installments`
--

INSERT INTO `fee_installments` (`id`, `student_id`, `amount`, `due_date`, `status`) VALUES
(1, 5, 40000.00, '2024-06-20', 'paid'),
(2, 5, 40000.00, '2024-09-20', 'pending'),
(3, 5, 40000.00, '2024-12-20', 'pending');

-- --------------------------------------------------------

--
-- Table structure for table `fee_payments`
--

CREATE TABLE `fee_payments` (
  `id` int(11) NOT NULL,
  `installment_id` int(11) DEFAULT NULL,
  `paid_amount` decimal(10,2) DEFAULT NULL,
  `payment_date` date DEFAULT NULL,
  `mode` varchar(50) DEFAULT NULL,
  `receipt_no` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `fee_payments`
--

INSERT INTO `fee_payments` (`id`, `installment_id`, `paid_amount`, `payment_date`, `mode`, `receipt_no`) VALUES
(1, 1, 40000.00, '2024-06-20', 'cash', 'RCT001');

-- --------------------------------------------------------

--
-- Table structure for table `fee_structures`
--

CREATE TABLE `fee_structures` (
  `id` int(11) NOT NULL,
  `course_id` int(11) DEFAULT NULL,
  `total_amount` decimal(10,2) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `fee_structures`
--

INSERT INTO `fee_structures` (`id`, `course_id`, `total_amount`) VALUES
(1, 1, 120000.00);

-- --------------------------------------------------------

--
-- Table structure for table `fee_types`
--

CREATE TABLE `fee_types` (
  `id` int(11) NOT NULL,
  `fee_type_name` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `fee_types`
--

INSERT INTO `fee_types` (`id`, `fee_type_name`) VALUES
(1, 'Admission Fee'),
(2, 'Monthly Fee'),
(3, 'Exam Fee'),
(4, 'Library Fee'),
(5, 'Course Fee');

-- --------------------------------------------------------

--
-- Table structure for table `inquiries`
--

CREATE TABLE `inquiries` (
  `id` int(11) NOT NULL,
  `student_name` varchar(100) DEFAULT NULL,
  `mobile` varchar(15) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `course_id` int(11) DEFAULT NULL,
  `source` varchar(50) DEFAULT NULL,
  `status_id` int(11) DEFAULT NULL,
  `assigned_counselor` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `inquiries`
--

INSERT INTO `inquiries` (`id`, `student_name`, `mobile`, `email`, `course_id`, `source`, `status_id`, `assigned_counselor`, `created_at`) VALUES
(1, 'Riya Mehta', '9000000005', 'riya.student@codetitan.com', 1, 'walk-in', 1, 4, '2026-01-05 06:37:34'),
(2, 'Kavya Mehta', '9000000005', 'kavya.student@codetitan.com', 1, 'walk-in', 1, 4, '2026-01-05 06:38:07'),
(3, 'Rahul Patel', '9876543210', 'rahul.patel@gmail.com', 2, 'walk-in', 1, 19, '2026-01-16 04:01:18'),
(4, 'Neha Shah', '9825012345', 'neha.shah@gmail.com', 2, 'walk-in', 2, 19, '2026-01-16 04:04:52'),
(5, 'Amit Mehta', '9898011122', 'amit.mehta@gmail.com', 3, 'walk-in', 1, 4, '2026-01-16 04:06:45'),
(6, 'Pooja Desai', '9909012345', 'pooja.desai@gmail.com', 3, 'walk-in', 2, 4, '2026-01-16 04:08:18'),
(7, 'Kunal Joshi', '9876509876', 'kunal.joshi@gmail.com', 6, 'walk-in', 2, 19, '2026-01-16 04:09:46'),
(8, 'Sneha Trivedi', '9898123456', 'sneha.trivadi@gmail.com', 6, 'walk-in', 1, 19, '2026-01-16 04:12:01'),
(9, 'Vishal Rana', '9812345678', 'vishal.rana@gmail.com', 7, 'walk-in', 2, 4, '2026-01-16 04:20:13'),
(10, 'Riya Bhatt', '9925012345', 'riya.bhatt@gmail.com', 7, 'walk-in', 2, 19, '2026-01-16 04:23:09');

-- --------------------------------------------------------

--
-- Table structure for table `inquiry_followups`
--

CREATE TABLE `inquiry_followups` (
  `id` int(11) NOT NULL,
  `inquiry_id` int(11) DEFAULT NULL,
  `counselor_id` int(11) DEFAULT NULL,
  `followup_date` date DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `next_followup_date` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `inquiry_followups`
--

INSERT INTO `inquiry_followups` (`id`, `inquiry_id`, `counselor_id`, `followup_date`, `notes`, `next_followup_date`) VALUES
(22, 1, 1, '2025-01-01', 'Initial follow-up, student interested in NEET course', '2025-01-04'),
(23, 1, 1, '2025-01-04', 'Explained fee structure and batch timings', '2025-01-07'),
(24, 2, 2, '2025-01-02', 'Parent requested callback in evening', '2025-01-05');

-- --------------------------------------------------------

--
-- Table structure for table `inquiry_status`
--

CREATE TABLE `inquiry_status` (
  `id` int(11) NOT NULL,
  `status_name` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `inquiry_status`
--

INSERT INTO `inquiry_status` (`id`, `status_name`) VALUES
(1, 'New'),
(2, 'Follow-up'),
(3, 'Demo Done'),
(4, 'Converted'),
(5, 'New'),
(6, 'Follow-up'),
(7, 'Demo Done'),
(8, 'Converted'),
(9, 'gffdf'),
(10, 'gffdf'),
(11, 'erered');

-- --------------------------------------------------------

--
-- Table structure for table `student_attendance`
--

CREATE TABLE `student_attendance` (
  `id` int(11) NOT NULL,
  `student_id` int(11) DEFAULT NULL,
  `batch_id` int(11) DEFAULT NULL,
  `attendance_date` date DEFAULT NULL,
  `status` enum('present','absent','leave') DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `student_attendance`
--

INSERT INTO `student_attendance` (`id`, `student_id`, `batch_id`, `attendance_date`, `status`) VALUES
(1, 5, 1, '2024-07-01', 'present'),
(2, 5, 1, '2024-07-02', 'absent');

-- --------------------------------------------------------

--
-- Table structure for table `student_documents`
--

CREATE TABLE `student_documents` (
  `id` int(11) NOT NULL,
  `student_id` int(11) DEFAULT NULL,
  `document_type` varchar(50) DEFAULT NULL,
  `file_path` varchar(255) DEFAULT NULL,
  `uploaded_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `student_documents`
--

INSERT INTO `student_documents` (`id`, `student_id`, `document_type`, `file_path`, `uploaded_at`) VALUES
(1, 30, 'Aadhar Card', 'uploads/documents/student2.pdf', '2025-01-05 04:45:00'),
(2, 30, '10th Marksheet', 'uploads/documents/vsmarksheet.pdf', '2025-01-05 04:50:00'),
(3, 29, 'Aadhar Card', 'uploads/documents/student3.pdf', '2025-01-06 05:30:00'),
(4, 29, '10th Marksheet', 'uploads/documents/ysmarksheet.pdf', '2025-01-06 05:35:00'),
(5, 31, 'Aadhar Card', 'uploads/documents/student4.pdf', '2025-01-07 04:00:00'),
(6, 31, '10th Marksheet', 'uploads/documents/dvmarksheet.pdf', '2025-01-07 04:10:00'),
(8, 27, '10th Marksheet', '	\r\nuploads/documents/pymarksheet.pdf', '2026-01-16 05:57:24'),
(10, 27, 'AAdhar Card', 'uploads/documents/student1.pdf', '2026-01-16 05:59:50'),
(11, 5, 'AAdhar Card', 'uploads/documents/student5.pdf', '2026-01-16 06:06:23'),
(12, 5, '10th Marksheet', 'uploads/documents/rmmarksheet.pdf', '2026-01-16 06:07:44');

-- --------------------------------------------------------

--
-- Table structure for table `student_profiles`
--

CREATE TABLE `student_profiles` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `course_id` int(11) DEFAULT NULL,
  `batch_id` int(11) DEFAULT NULL,
  `admission_date` date DEFAULT NULL,
  `admission_status` enum('active','inactive','completed') DEFAULT NULL,
  `gender` varchar(10) DEFAULT NULL,
  `date_of_birth` date DEFAULT NULL,
  `address` text DEFAULT NULL,
  `city` varchar(50) DEFAULT NULL,
  `state` varchar(50) DEFAULT NULL,
  `pincode` varchar(10) DEFAULT NULL,
  `photo` varchar(255) DEFAULT NULL,
  `parent_name` varchar(100) DEFAULT NULL,
  `parent_relation` varchar(20) DEFAULT NULL,
  `parent_mobile` varchar(15) DEFAULT NULL,
  `parent_email` varchar(100) DEFAULT NULL,
  `parent_occupation` varchar(100) DEFAULT NULL,
  `emergency_contact` varchar(15) DEFAULT NULL,
  `remarks` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `student_profiles`
--

INSERT INTO `student_profiles` (`id`, `user_id`, `course_id`, `batch_id`, `admission_date`, `admission_status`, `gender`, `date_of_birth`, `address`, `city`, `state`, `pincode`, `photo`, `parent_name`, `parent_relation`, `parent_mobile`, `parent_email`, `parent_occupation`, `emergency_contact`, `remarks`, `created_at`, `updated_at`) VALUES
(1, 5, 1, 1, '2024-06-15', 'active', 'Female', '2006-08-12', 'Satellite Road', 'Ahmedabad', 'Gujarat', '380015', 'uploads/profile/pic1.jpg', 'Suresh Mehta', 'Father', '9000000006', 'suresh.parent@codetitan.com', 'Farmer', '9876543210', 'Medical emergency contact', '2026-01-05 06:36:15', '2026-01-16 16:29:50'),
(2, 27, 2, 2, '2024-01-03', 'active', 'Female', '2006-01-10', 'near baypass road,Ratanpar', 'surat', 'Gujrat', '363020', 'uploads/profile/pic2.jpg', 'Rahulbhai', 'Father', '6789765467', 'rahul7@gmail.com', 'Businessman', '9123456780', 'Neighbor available nearby', '2026-01-13 07:14:40', '2026-01-16 16:31:54'),
(3, 29, 3, 3, '2026-01-01', 'active', 'Female', '2006-11-02', 'Near Mahadev Mandir,Katargam', 'Surat', 'Gujrat', '300087', 'uploads/profile/pic3.jpg', 'Atulkumar', 'Father', '9000000009', 'atul123@gmail.com', 'Government Clerk', '9988776655', 'Uncle as emergency contact', '2026-01-15 15:22:36', '2026-01-16 16:34:50'),
(4, 30, 7, 8, '2025-12-01', 'active', 'Female', '2005-03-12', 'Near Swaminarayan Mandir, Vesu', 'Ahemdabad', 'Gujrat', '343466', 'uploads/profile/pic4.jpg', 'Rajeshbhai', 'Father', '9000000011', 'Rajesh44@gmail.com', 'Private Employee', '9012345678', 'Parents both reachable', '2026-01-15 15:29:02', '2026-01-16 16:38:41'),
(5, 31, 6, 7, '2025-11-01', 'active', 'Female', '2005-12-01', 'Subhash chowk, vesu', 'Surat', 'Gujrat', '343422', 'uploads/profile/pic5.jpg', 'Aakashbhai', 'Father', '9000000012', 'aakash123@gmail.com', 'Shop Owner', '8899776654', 'Local guardian contact', '2026-01-15 15:35:03', '2026-01-16 16:40:16');

-- --------------------------------------------------------

--
-- Table structure for table `study_materials`
--

CREATE TABLE `study_materials` (
  `id` int(11) NOT NULL,
  `faculty_id` int(11) DEFAULT NULL,
  `batch_id` int(11) DEFAULT NULL,
  `title` varchar(100) DEFAULT NULL,
  `file_path` varchar(255) DEFAULT NULL,
  `uploaded_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `study_materials`
--

INSERT INTO `study_materials` (`id`, `faculty_id`, `batch_id`, `title`, `file_path`, `uploaded_at`) VALUES
(1, 2, 1, 'Physics chapter 1', 'uploads/notes/neet.pdf', '2026-01-05 06:40:50'),
(2, 21, 2, 'JEE Sample Paper', 'uploads/notes/jee.pdf', '2026-01-16 06:54:59'),
(3, 20, 3, 'Kotlin chapter 2', 'uploads/notes/bca.pdf', '2026-01-16 07:24:48'),
(4, 20, 7, 'Financial Account notes', 'uploads/notes/bcom.pdf', '2026-01-16 07:26:03'),
(5, 22, 8, 'MIS chapter 3', 'uploads/notes/bba.pdf', '2026-01-16 07:28:56');

-- --------------------------------------------------------

--
-- Table structure for table `subjects`
--

CREATE TABLE `subjects` (
  `id` int(11) NOT NULL,
  `subject_name` varchar(100) DEFAULT NULL,
  `course_id` int(11) DEFAULT NULL,
  `status` enum('active','inactive') DEFAULT 'active'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `subjects`
--

INSERT INTO `subjects` (`id`, `subject_name`, `course_id`, `status`) VALUES
(1, 'Physics', 1, 'inactive'),
(2, 'Chemistry', 1, 'active'),
(3, 'Biology', 1, 'active'),
(4, 'Physics', 2, 'inactive'),
(6, 'Programming Fundamentals', 3, 'active'),
(11, 'Cyber Security', 3, 'active'),
(12, 'Bussiness law', 7, 'active'),
(13, 'Financial Accounting', 7, 'active'),
(14, ' Cost Accounting', 6, 'active'),
(15, 'Economics', 6, 'active');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) DEFAULT NULL,
  `mobile` varchar(15) DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','faculty','counselor','student','parent','staff') NOT NULL,
  `status` enum('active','inactive') DEFAULT 'active',
  `gender` enum('male','female','other') DEFAULT NULL,
  `address` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `mobile`, `password`, `role`, `status`, `gender`, `address`, `created_at`, `updated_at`) VALUES
(1, 'Admin User', 'admin@codetitan.com', '9000000001', 'admin123', 'admin', 'active', 'male', 'Shree Nagar Society, Near Bus Stand', '2026-01-05 06:34:25', '2026-01-16 16:51:27'),
(2, 'Rahul Sharma', 'rahul.faculty@codetitan.com', '9000000002', 'faculty123', 'faculty', 'inactive', 'male', '45, Patel Faliya, Opp. Primary School', '2026-01-05 06:34:25', '2026-01-16 16:52:12'),
(3, 'Neha Patel', 'neha.faculty@codetitan.com', '9000000003', 'faculty123', 'faculty', 'active', 'female', 'A-302, Sai Residency, Station Road', '2026-01-05 06:34:25', '2026-01-16 16:54:28'),
(4, 'Amit Verma', 'amit.counselor@codetitan.com', '9000000004', 'counselor123', 'counselor', 'active', 'male', 'Krishna Apartment, College Road', '2026-01-05 06:34:25', '2026-01-16 16:58:22'),
(5, 'Riya Mehta', 'riya.student@codetitan.com', '9000000005', 'student123', 'student', 'active', 'female', 'Gokul Park Society, Zadeshwar Road', '2026-01-05 06:34:25', '2026-01-16 16:57:36'),
(6, 'Suresh Mehta', 'suresh.parent@codetitan.com', '9000000006', 'parent123', 'parent', 'inactive', 'male', 'Shanti Nagar, Near Hanuman Temple', '2026-01-05 06:34:25', '2026-01-16 17:02:49'),
(7, 'Pooja Shah', 'pooja.staff@codetitan.com', '9000000007', 'staff123', 'staff', 'active', 'female', 'Mahavir Society, NH-8, Surat', '2026-01-05 06:34:25', '2026-01-16 16:59:56'),
(19, 'Kuldeep Khandla', 'kuldeep.counselor@codetitan.com', '9500003451', 'counselor123', 'counselor', 'active', 'male', 'Akash residency,11FF,Near Manki Circle,Surendranagar', '2026-01-10 06:36:08', '2026-01-16 17:03:47'),
(20, 'Ravi Talsaniya', 'rtalsaniya12@gmail.com', '9832415694', 'faculty123', 'faculty', 'active', 'male', 'Near rameshwar township,surendranagar', '2026-01-10 06:41:17', '2026-01-16 17:04:16'),
(21, 'Manish Gohil', 'mgohil23@gmail.com', '9913627255', 'faculty234', 'faculty', 'active', 'male', 'Near Dev-nanadanTownship,Ratanpar', '2026-01-10 06:45:23', '2026-01-16 17:05:32'),
(22, 'Arit Parmar', 'aritparmar123@gmail.com', '9876549251', 'faculty234', 'faculty', 'active', 'male', 'Nr.Collector office,Tower Road,Surendranagar', '2026-01-10 06:50:20', '2026-01-16 17:06:19'),
(27, 'priya yadav', 'priya.student@codetitan.com', '4578767676', 'student123', 'student', 'active', 'female', 'near baypass road,ratanpar', '2026-01-13 06:53:04', '2026-01-13 06:53:04'),
(29, 'Yashvi Patel', 'yashvi.student@gmail.com', '9000000008', 'student123', 'student', 'active', 'female', 'Laxmi Villa, Behind City Mall, Ahmedabad', '2026-01-15 15:18:04', '2026-01-16 17:00:36'),
(30, 'Vaidehi Sukla', 'vaidehi.student@gmail.com', '9000000010', 'student123', 'student', 'active', 'female', 'House No. 61, Navdurga Society', '2026-01-15 15:25:12', '2026-01-16 17:01:37'),
(31, 'Divya Rathore', 'divya.student@gmail.com', '9000000012', 'divya123', 'student', 'inactive', 'female', 'Radhe Heights, Ring Road', '2026-01-15 15:31:29', '2026-01-16 17:02:26');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admissions`
--
ALTER TABLE `admissions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `inquiry_id` (`inquiry_id`),
  ADD KEY `student_id` (`student_id`),
  ADD KEY `course_id` (`course_id`),
  ADD KEY `batch_id` (`batch_id`);

--
-- Indexes for table `batches`
--
ALTER TABLE `batches`
  ADD PRIMARY KEY (`id`),
  ADD KEY `course_id` (`course_id`);

--
-- Indexes for table `batch_students`
--
ALTER TABLE `batch_students`
  ADD PRIMARY KEY (`id`),
  ADD KEY `batch_id` (`batch_id`),
  ADD KEY `student_id` (`student_id`);

--
-- Indexes for table `blog`
--
ALTER TABLE `blog`
  ADD PRIMARY KEY (`bid`),
  ADD UNIQUE KEY `slug` (`slug`);

--
-- Indexes for table `counselor_profiles`
--
ALTER TABLE `counselor_profiles`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `courses`
--
ALTER TABLE `courses`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `demo_classes`
--
ALTER TABLE `demo_classes`
  ADD PRIMARY KEY (`id`),
  ADD KEY `inquiry_id` (`inquiry_id`),
  ADD KEY `batch_id` (`batch_id`),
  ADD KEY `faculty_id` (`faculty_id`);

--
-- Indexes for table `faculty_attendance`
--
ALTER TABLE `faculty_attendance`
  ADD PRIMARY KEY (`id`),
  ADD KEY `faculty_id` (`faculty_id`);

--
-- Indexes for table `faculty_batch_subjects`
--
ALTER TABLE `faculty_batch_subjects`
  ADD PRIMARY KEY (`id`),
  ADD KEY `faculty_id` (`faculty_id`),
  ADD KEY `batch_id` (`batch_id`),
  ADD KEY `subject_id` (`subject_id`);

--
-- Indexes for table `faculty_profiles`
--
ALTER TABLE `faculty_profiles`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `fee_installments`
--
ALTER TABLE `fee_installments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `student_id` (`student_id`);

--
-- Indexes for table `fee_payments`
--
ALTER TABLE `fee_payments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `installment_id` (`installment_id`);

--
-- Indexes for table `fee_structures`
--
ALTER TABLE `fee_structures`
  ADD PRIMARY KEY (`id`),
  ADD KEY `course_id` (`course_id`);

--
-- Indexes for table `fee_types`
--
ALTER TABLE `fee_types`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `inquiries`
--
ALTER TABLE `inquiries`
  ADD PRIMARY KEY (`id`),
  ADD KEY `course_id` (`course_id`),
  ADD KEY `status_id` (`status_id`),
  ADD KEY `assigned_counselor` (`assigned_counselor`);

--
-- Indexes for table `inquiry_followups`
--
ALTER TABLE `inquiry_followups`
  ADD PRIMARY KEY (`id`),
  ADD KEY `inquiry_id` (`inquiry_id`),
  ADD KEY `counselor_id` (`counselor_id`);

--
-- Indexes for table `inquiry_status`
--
ALTER TABLE `inquiry_status`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `student_attendance`
--
ALTER TABLE `student_attendance`
  ADD PRIMARY KEY (`id`),
  ADD KEY `student_id` (`student_id`),
  ADD KEY `batch_id` (`batch_id`);

--
-- Indexes for table `student_documents`
--
ALTER TABLE `student_documents`
  ADD PRIMARY KEY (`id`),
  ADD KEY `student_id` (`student_id`);

--
-- Indexes for table `student_profiles`
--
ALTER TABLE `student_profiles`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `course_id` (`course_id`),
  ADD KEY `batch_id` (`batch_id`);

--
-- Indexes for table `study_materials`
--
ALTER TABLE `study_materials`
  ADD PRIMARY KEY (`id`),
  ADD KEY `faculty_id` (`faculty_id`),
  ADD KEY `batch_id` (`batch_id`);

--
-- Indexes for table `subjects`
--
ALTER TABLE `subjects`
  ADD PRIMARY KEY (`id`),
  ADD KEY `course_id` (`course_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`),
  ADD UNIQUE KEY `mobile` (`mobile`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admissions`
--
ALTER TABLE `admissions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `batches`
--
ALTER TABLE `batches`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `batch_students`
--
ALTER TABLE `batch_students`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `blog`
--
ALTER TABLE `blog`
  MODIFY `bid` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `counselor_profiles`
--
ALTER TABLE `counselor_profiles`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `courses`
--
ALTER TABLE `courses`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `demo_classes`
--
ALTER TABLE `demo_classes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `faculty_attendance`
--
ALTER TABLE `faculty_attendance`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `faculty_batch_subjects`
--
ALTER TABLE `faculty_batch_subjects`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `faculty_profiles`
--
ALTER TABLE `faculty_profiles`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `fee_installments`
--
ALTER TABLE `fee_installments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `fee_payments`
--
ALTER TABLE `fee_payments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `fee_structures`
--
ALTER TABLE `fee_structures`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `fee_types`
--
ALTER TABLE `fee_types`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10001;

--
-- AUTO_INCREMENT for table `inquiries`
--
ALTER TABLE `inquiries`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `inquiry_followups`
--
ALTER TABLE `inquiry_followups`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- AUTO_INCREMENT for table `inquiry_status`
--
ALTER TABLE `inquiry_status`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `student_attendance`
--
ALTER TABLE `student_attendance`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `student_documents`
--
ALTER TABLE `student_documents`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `student_profiles`
--
ALTER TABLE `student_profiles`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `study_materials`
--
ALTER TABLE `study_materials`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `subjects`
--
ALTER TABLE `subjects`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=33;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `admissions`
--
ALTER TABLE `admissions`
  ADD CONSTRAINT `admissions_ibfk_1` FOREIGN KEY (`inquiry_id`) REFERENCES `inquiries` (`id`),
  ADD CONSTRAINT `admissions_ibfk_2` FOREIGN KEY (`student_id`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `admissions_ibfk_3` FOREIGN KEY (`course_id`) REFERENCES `courses` (`id`),
  ADD CONSTRAINT `admissions_ibfk_4` FOREIGN KEY (`batch_id`) REFERENCES `batches` (`id`);

--
-- Constraints for table `batches`
--
ALTER TABLE `batches`
  ADD CONSTRAINT `batches_ibfk_1` FOREIGN KEY (`course_id`) REFERENCES `courses` (`id`);

--
-- Constraints for table `batch_students`
--
ALTER TABLE `batch_students`
  ADD CONSTRAINT `batch_students_ibfk_1` FOREIGN KEY (`batch_id`) REFERENCES `batches` (`id`),
  ADD CONSTRAINT `batch_students_ibfk_2` FOREIGN KEY (`student_id`) REFERENCES `users` (`id`);

--
-- Constraints for table `counselor_profiles`
--
ALTER TABLE `counselor_profiles`
  ADD CONSTRAINT `counselor_profiles_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);

--
-- Constraints for table `demo_classes`
--
ALTER TABLE `demo_classes`
  ADD CONSTRAINT `demo_classes_ibfk_1` FOREIGN KEY (`inquiry_id`) REFERENCES `inquiries` (`id`),
  ADD CONSTRAINT `demo_classes_ibfk_2` FOREIGN KEY (`batch_id`) REFERENCES `batches` (`id`),
  ADD CONSTRAINT `demo_classes_ibfk_3` FOREIGN KEY (`faculty_id`) REFERENCES `users` (`id`);

--
-- Constraints for table `faculty_attendance`
--
ALTER TABLE `faculty_attendance`
  ADD CONSTRAINT `faculty_attendance_ibfk_1` FOREIGN KEY (`faculty_id`) REFERENCES `users` (`id`);

--
-- Constraints for table `faculty_batch_subjects`
--
ALTER TABLE `faculty_batch_subjects`
  ADD CONSTRAINT `faculty_batch_subjects_ibfk_1` FOREIGN KEY (`faculty_id`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `faculty_batch_subjects_ibfk_2` FOREIGN KEY (`batch_id`) REFERENCES `batches` (`id`),
  ADD CONSTRAINT `faculty_batch_subjects_ibfk_3` FOREIGN KEY (`subject_id`) REFERENCES `subjects` (`id`);

--
-- Constraints for table `faculty_profiles`
--
ALTER TABLE `faculty_profiles`
  ADD CONSTRAINT `faculty_profiles_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);

--
-- Constraints for table `fee_installments`
--
ALTER TABLE `fee_installments`
  ADD CONSTRAINT `fee_installments_ibfk_1` FOREIGN KEY (`student_id`) REFERENCES `users` (`id`);

--
-- Constraints for table `fee_payments`
--
ALTER TABLE `fee_payments`
  ADD CONSTRAINT `fee_payments_ibfk_1` FOREIGN KEY (`installment_id`) REFERENCES `fee_installments` (`id`);

--
-- Constraints for table `fee_structures`
--
ALTER TABLE `fee_structures`
  ADD CONSTRAINT `fee_structures_ibfk_1` FOREIGN KEY (`course_id`) REFERENCES `courses` (`id`);

--
-- Constraints for table `inquiries`
--
ALTER TABLE `inquiries`
  ADD CONSTRAINT `inquiries_ibfk_1` FOREIGN KEY (`course_id`) REFERENCES `courses` (`id`),
  ADD CONSTRAINT `inquiries_ibfk_2` FOREIGN KEY (`status_id`) REFERENCES `inquiry_status` (`id`),
  ADD CONSTRAINT `inquiries_ibfk_3` FOREIGN KEY (`assigned_counselor`) REFERENCES `users` (`id`);

--
-- Constraints for table `inquiry_followups`
--
ALTER TABLE `inquiry_followups`
  ADD CONSTRAINT `inquiry_followups_ibfk_1` FOREIGN KEY (`inquiry_id`) REFERENCES `inquiries` (`id`),
  ADD CONSTRAINT `inquiry_followups_ibfk_2` FOREIGN KEY (`counselor_id`) REFERENCES `users` (`id`);

--
-- Constraints for table `student_attendance`
--
ALTER TABLE `student_attendance`
  ADD CONSTRAINT `student_attendance_ibfk_1` FOREIGN KEY (`student_id`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `student_attendance_ibfk_2` FOREIGN KEY (`batch_id`) REFERENCES `batches` (`id`);

--
-- Constraints for table `student_documents`
--
ALTER TABLE `student_documents`
  ADD CONSTRAINT `student_documents_ibfk_1` FOREIGN KEY (`student_id`) REFERENCES `users` (`id`);

--
-- Constraints for table `student_profiles`
--
ALTER TABLE `student_profiles`
  ADD CONSTRAINT `student_profiles_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `student_profiles_ibfk_2` FOREIGN KEY (`course_id`) REFERENCES `courses` (`id`),
  ADD CONSTRAINT `student_profiles_ibfk_3` FOREIGN KEY (`batch_id`) REFERENCES `batches` (`id`);

--
-- Constraints for table `study_materials`
--
ALTER TABLE `study_materials`
  ADD CONSTRAINT `study_materials_ibfk_1` FOREIGN KEY (`faculty_id`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `study_materials_ibfk_2` FOREIGN KEY (`batch_id`) REFERENCES `batches` (`id`);

--
-- Constraints for table `subjects`
--
ALTER TABLE `subjects`
  ADD CONSTRAINT `subjects_ibfk_1` FOREIGN KEY (`course_id`) REFERENCES `courses` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
