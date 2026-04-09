-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Apr 09, 2026 at 05:09 AM
-- Server version: 8.4.3
-- PHP Version: 8.3.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `jtour`
--

-- --------------------------------------------------------

--
-- Table structure for table `blogs`
--

CREATE TABLE `blogs` (
  `id` bigint UNSIGNED NOT NULL,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `content` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `featured_image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `author_name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `tags` text COLLATE utf8mb4_unicode_ci,
  `meta_title` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `meta_description` text COLLATE utf8mb4_unicode_ci,
  `meta_keywords` text COLLATE utf8mb4_unicode_ci,
  `canonical_url` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `og_title` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `og_description` text COLLATE utf8mb4_unicode_ci,
  `og_image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` enum('draft','published') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'draft',
  `published_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `blogs`
--

INSERT INTO `blogs` (`id`, `title`, `slug`, `content`, `featured_image`, `author_name`, `tags`, `meta_title`, `meta_description`, `meta_keywords`, `canonical_url`, `og_title`, `og_description`, `og_image`, `status`, `published_at`, `created_at`, `updated_at`) VALUES
(2, 'Travel Is More Than Just Reaching a Destination', 'Travel Is More Than Just Reaching a Destination', '<p dir=\"ltr\" style=\"line-height:1.38;margin-top:12pt;margin-bottom:12pt;\"><span style=\"font-size:11pt;font-family:Arial,sans-serif;color:#000000;background-color:transparent;font-weight:400;font-style:normal;font-variant:normal;text-decoration:none;vertical-align:baseline;white-space:pre;white-space:pre-wrap;\">Many people think that travel is only about reaching from one place to another. But in reality, travel is about the experience, comfort, and memories created along the way.</span></p><p dir=\"ltr\" style=\"line-height:1.38;margin-top:12pt;margin-bottom:12pt;\"><span style=\"font-size:11pt;font-family:Arial,sans-serif;color:#000000;background-color:transparent;font-weight:400;font-style:normal;font-variant:normal;text-decoration:none;vertical-align:baseline;white-space:pre;white-space:pre-wrap;\">A reliable travel service ensures:</span></p><ul style=\"margin-top:0;margin-bottom:0;padding-inline-start:48px;\"><li dir=\"ltr\" style=\"list-style-type:disc;font-size:11pt;font-family:Arial,sans-serif;color:#000000;background-color:transparent;font-weight:400;font-style:normal;font-variant:normal;text-decoration:none;vertical-align:baseline;white-space:pre;\" aria-level=\"1\"><p dir=\"ltr\" style=\"line-height:1.38;margin-top:12pt;margin-bottom:0pt;\" role=\"presentation\"><span style=\"font-size:11pt;font-family:Arial,sans-serif;color:#000000;background-color:transparent;font-weight:400;font-style:normal;font-variant:normal;text-decoration:none;vertical-align:baseline;white-space:pre;white-space:pre-wrap;\">Comfortable seating and clean vehicles</span></p></li><li dir=\"ltr\" style=\"list-style-type:disc;font-size:11pt;font-family:Arial,sans-serif;color:#000000;background-color:transparent;font-weight:400;font-style:normal;font-variant:normal;text-decoration:none;vertical-align:baseline;white-space:pre;\" aria-level=\"1\"><p dir=\"ltr\" style=\"line-height:1.38;margin-top:0pt;margin-bottom:0pt;\" role=\"presentation\"><span style=\"font-size:11pt;font-family:Arial,sans-serif;color:#000000;background-color:transparent;font-weight:400;font-style:normal;font-variant:normal;text-decoration:none;vertical-align:baseline;white-space:pre;white-space:pre-wrap;\">Safe driving and experienced drivers</span></p></li><li dir=\"ltr\" style=\"list-style-type:disc;font-size:11pt;font-family:Arial,sans-serif;color:#000000;background-color:transparent;font-weight:400;font-style:normal;font-variant:normal;text-decoration:none;vertical-align:baseline;white-space:pre;\" aria-level=\"1\"><p dir=\"ltr\" style=\"line-height:1.38;margin-top:0pt;margin-bottom:0pt;\" role=\"presentation\"><span style=\"font-size:11pt;font-family:Arial,sans-serif;color:#000000;background-color:transparent;font-weight:400;font-style:normal;font-variant:normal;text-decoration:none;vertical-align:baseline;white-space:pre;white-space:pre-wrap;\">Timely pickup and drop</span></p></li><li dir=\"ltr\" style=\"list-style-type:disc;font-size:11pt;font-family:Arial,sans-serif;color:#000000;background-color:transparent;font-weight:400;font-style:normal;font-variant:normal;text-decoration:none;vertical-align:baseline;white-space:pre;\" aria-level=\"1\"><p dir=\"ltr\" style=\"line-height:1.38;margin-top:0pt;margin-bottom:12pt;\" role=\"presentation\"><span style=\"font-size:11pt;font-family:Arial,sans-serif;color:#000000;background-color:transparent;font-weight:400;font-style:normal;font-variant:normal;text-decoration:none;vertical-align:baseline;white-space:pre;white-space:pre-wrap;\">Stress-free travel experience</span></p></li></ul><p dir=\"ltr\" style=\"line-height:1.38;margin-top:12pt;margin-bottom:12pt;\"><span style=\"font-size:11pt;font-family:Arial,sans-serif;color:#000000;background-color:transparent;font-weight:400;font-style:normal;font-variant:normal;text-decoration:none;vertical-align:baseline;white-space:pre;white-space:pre-wrap;\">When you choose a professional travel service like </span><span style=\"font-size:11pt;font-family:Arial,sans-serif;color:#000000;background-color:transparent;font-weight:700;font-style:normal;font-variant:normal;text-decoration:none;vertical-align:baseline;white-space:pre;white-space:pre-wrap;\">Jay Jagannath Tour &amp; Travel</span><span style=\"font-size:11pt;font-family:Arial,sans-serif;color:#000000;background-color:transparent;font-weight:400;font-style:normal;font-variant:normal;text-decoration:none;vertical-align:baseline;white-space:pre;white-space:pre-wrap;\">, you get more than just transportation—you get a complete travel experience.</span></p><h2 dir=\"ltr\" style=\"line-height:1.38;margin-top:18pt;margin-bottom:4pt;\"><span style=\"font-size:17pt;font-family:Arial,sans-serif;color:#000000;background-color:transparent;font-weight:700;font-style:normal;font-variant:normal;text-decoration:none;vertical-align:baseline;white-space:pre;white-space:pre-wrap;\">Importance of Reliable Local Taxi Services</span></h2><p dir=\"ltr\" style=\"line-height:1.38;margin-top:12pt;margin-bottom:12pt;\"><span style=\"font-size:11pt;font-family:Arial,sans-serif;color:#000000;background-color:transparent;font-weight:400;font-style:normal;font-variant:normal;text-decoration:none;vertical-align:baseline;white-space:pre;white-space:pre-wrap;\">Local travel is something we all need regularly, whether it’s for office work, shopping, or personal errands. Choosing a reliable taxi service can save you time and reduce stress.</span></p><p dir=\"ltr\" style=\"line-height:1.38;margin-top:12pt;margin-bottom:12pt;\"><span style=\"font-size:11pt;font-family:Arial,sans-serif;color:#000000;background-color:transparent;font-weight:400;font-style:normal;font-variant:normal;text-decoration:none;vertical-align:baseline;white-space:pre;white-space:pre-wrap;\">A good local taxi service provides:</span></p><ul style=\"margin-top:0;margin-bottom:0;padding-inline-start:48px;\"><li dir=\"ltr\" style=\"list-style-type:disc;font-size:11pt;font-family:Arial,sans-serif;color:#000000;background-color:transparent;font-weight:400;font-style:normal;font-variant:normal;text-decoration:none;vertical-align:baseline;white-space:pre;\" aria-level=\"1\"><p dir=\"ltr\" style=\"line-height:1.38;margin-top:12pt;margin-bottom:0pt;\" role=\"presentation\"><span style=\"font-size:11pt;font-family:Arial,sans-serif;color:#000000;background-color:transparent;font-weight:400;font-style:normal;font-variant:normal;text-decoration:none;vertical-align:baseline;white-space:pre;white-space:pre-wrap;\">Quick and easy booking</span></p></li><li dir=\"ltr\" style=\"list-style-type:disc;font-size:11pt;font-family:Arial,sans-serif;color:#000000;background-color:transparent;font-weight:400;font-style:normal;font-variant:normal;text-decoration:none;vertical-align:baseline;white-space:pre;\" aria-level=\"1\"><p dir=\"ltr\" style=\"line-height:1.38;margin-top:0pt;margin-bottom:0pt;\" role=\"presentation\"><span style=\"font-size:11pt;font-family:Arial,sans-serif;color:#000000;background-color:transparent;font-weight:400;font-style:normal;font-variant:normal;text-decoration:none;vertical-align:baseline;white-space:pre;white-space:pre-wrap;\">On-time service</span></p></li><li dir=\"ltr\" style=\"list-style-type:disc;font-size:11pt;font-family:Arial,sans-serif;color:#000000;background-color:transparent;font-weight:400;font-style:normal;font-variant:normal;text-decoration:none;vertical-align:baseline;white-space:pre;\" aria-level=\"1\"><p dir=\"ltr\" style=\"line-height:1.38;margin-top:0pt;margin-bottom:0pt;\" role=\"presentation\"><span style=\"font-size:11pt;font-family:Arial,sans-serif;color:#000000;background-color:transparent;font-weight:400;font-style:normal;font-variant:normal;text-decoration:none;vertical-align:baseline;white-space:pre;white-space:pre-wrap;\">Affordable pricing</span></p></li><li dir=\"ltr\" style=\"list-style-type:disc;font-size:11pt;font-family:Arial,sans-serif;color:#000000;background-color:transparent;font-weight:400;font-style:normal;font-variant:normal;text-decoration:none;vertical-align:baseline;white-space:pre;\" aria-level=\"1\"><p dir=\"ltr\" style=\"line-height:1.38;margin-top:0pt;margin-bottom:12pt;\" role=\"presentation\"><span style=\"font-size:11pt;font-family:Arial,sans-serif;color:#000000;background-color:transparent;font-weight:400;font-style:normal;font-variant:normal;text-decoration:none;vertical-align:baseline;white-space:pre;white-space:pre-wrap;\">Knowledgeable drivers</span></p></li></ul><p dir=\"ltr\" style=\"line-height:1.38;margin-top:12pt;margin-bottom:12pt;\"><span style=\"font-size:11pt;font-family:Arial,sans-serif;color:#000000;background-color:transparent;font-weight:400;font-style:normal;font-variant:normal;text-decoration:none;vertical-align:baseline;white-space:pre;white-space:pre-wrap;\">If your taxi service is late or unreliable, it can affect your entire schedule. That’s why it is important to choose a trusted provider who values your time.</span></p><h2 dir=\"ltr\" style=\"line-height:1.38;margin-top:18pt;margin-bottom:4pt;\"><span style=\"font-size:17pt;font-family:Arial,sans-serif;color:#000000;background-color:transparent;font-weight:700;font-style:normal;font-variant:normal;text-decoration:none;vertical-align:baseline;white-space:pre;white-space:pre-wrap;\">Enhancing Travel with Tour Packages</span></h2><p dir=\"ltr\" style=\"line-height:1.38;margin-top:12pt;margin-bottom:12pt;\"><span style=\"font-size:11pt;font-family:Arial,sans-serif;color:#000000;background-color:transparent;font-weight:400;font-style:normal;font-variant:normal;text-decoration:none;vertical-align:baseline;white-space:pre;white-space:pre-wrap;\">Tour packages are a great way to explore new destinations without worrying about planning. A well-organized tour package takes care of transportation, route planning, and scheduling.</span></p><p dir=\"ltr\" style=\"line-height:1.38;margin-top:12pt;margin-bottom:12pt;\"><span style=\"font-size:11pt;font-family:Arial,sans-serif;color:#000000;background-color:transparent;font-weight:400;font-style:normal;font-variant:normal;text-decoration:none;vertical-align:baseline;white-space:pre;white-space:pre-wrap;\">For example, Odisha offers beautiful destinations like Puri, Konark, and Chilika Lake. A professional travel service ensures that you visit all these places comfortably and without confusion.</span></p><p dir=\"ltr\" style=\"line-height:1.38;margin-top:12pt;margin-bottom:12pt;\"><span style=\"font-size:11pt;font-family:Arial,sans-serif;color:#000000;background-color:transparent;font-weight:400;font-style:normal;font-variant:normal;text-decoration:none;vertical-align:baseline;white-space:pre;white-space:pre-wrap;\">Benefits of tour packages include:</span></p><ul style=\"margin-top:0;margin-bottom:0;padding-inline-start:48px;\"><li dir=\"ltr\" style=\"list-style-type:disc;font-size:11pt;font-family:Arial,sans-serif;color:#000000;background-color:transparent;font-weight:400;font-style:normal;font-variant:normal;text-decoration:none;vertical-align:baseline;white-space:pre;\" aria-level=\"1\"><p dir=\"ltr\" style=\"line-height:1.38;margin-top:12pt;margin-bottom:0pt;\" role=\"presentation\"><span style=\"font-size:11pt;font-family:Arial,sans-serif;color:#000000;background-color:transparent;font-weight:400;font-style:normal;font-variant:normal;text-decoration:none;vertical-align:baseline;white-space:pre;white-space:pre-wrap;\">Proper planning and time management</span></p></li><li dir=\"ltr\" style=\"list-style-type:disc;font-size:11pt;font-family:Arial,sans-serif;color:#000000;background-color:transparent;font-weight:400;font-style:normal;font-variant:normal;text-decoration:none;vertical-align:baseline;white-space:pre;\" aria-level=\"1\"><p dir=\"ltr\" style=\"line-height:1.38;margin-top:0pt;margin-bottom:0pt;\" role=\"presentation\"><span style=\"font-size:11pt;font-family:Arial,sans-serif;color:#000000;background-color:transparent;font-weight:400;font-style:normal;font-variant:normal;text-decoration:none;vertical-align:baseline;white-space:pre;white-space:pre-wrap;\">Comfortable travel arrangements</span></p></li><li dir=\"ltr\" style=\"list-style-type:disc;font-size:11pt;font-family:Arial,sans-serif;color:#000000;background-color:transparent;font-weight:400;font-style:normal;font-variant:normal;text-decoration:none;vertical-align:baseline;white-space:pre;\" aria-level=\"1\"><p dir=\"ltr\" style=\"line-height:1.38;margin-top:0pt;margin-bottom:0pt;\" role=\"presentation\"><span style=\"font-size:11pt;font-family:Arial,sans-serif;color:#000000;background-color:transparent;font-weight:400;font-style:normal;font-variant:normal;text-decoration:none;vertical-align:baseline;white-space:pre;white-space:pre-wrap;\">Stress-free experience</span></p></li><li dir=\"ltr\" style=\"list-style-type:disc;font-size:11pt;font-family:Arial,sans-serif;color:#000000;background-color:transparent;font-weight:400;font-style:normal;font-variant:normal;text-decoration:none;vertical-align:baseline;white-space:pre;\" aria-level=\"1\"><p dir=\"ltr\" style=\"line-height:1.38;margin-top:0pt;margin-bottom:12pt;\" role=\"presentation\"><span style=\"font-size:11pt;font-family:Arial,sans-serif;color:#000000;background-color:transparent;font-weight:400;font-style:normal;font-variant:normal;text-decoration:none;vertical-align:baseline;white-space:pre;white-space:pre-wrap;\">Better exploration of destinations</span></p></li></ul><h2 dir=\"ltr\" style=\"line-height:1.38;margin-top:18pt;margin-bottom:4pt;\"><span style=\"font-size:17pt;font-family:Arial,sans-serif;color:#000000;background-color:transparent;font-weight:700;font-style:normal;font-variant:normal;text-decoration:none;vertical-align:baseline;white-space:pre;white-space:pre-wrap;\">&nbsp;Safe and Comfortable Outstation Travel</span></h2><p dir=\"ltr\" style=\"line-height:1.38;margin-top:12pt;margin-bottom:12pt;\"><span style=\"font-size:11pt;font-family:Arial,sans-serif;color:#000000;background-color:transparent;font-weight:400;font-style:normal;font-variant:normal;text-decoration:none;vertical-align:baseline;white-space:pre;white-space:pre-wrap;\">Outstation travel involves long-distance journeys, which require proper planning and reliable transportation. Choosing the right travel service ensures your safety and comfort during the journey.</span></p><p dir=\"ltr\" style=\"line-height:1.38;margin-top:12pt;margin-bottom:12pt;\"><span style=\"font-size:11pt;font-family:Arial,sans-serif;color:#000000;background-color:transparent;font-weight:400;font-style:normal;font-variant:normal;text-decoration:none;vertical-align:baseline;white-space:pre;white-space:pre-wrap;\">A professional travel provider offers:</span></p><ul style=\"margin-top:0;margin-bottom:0;padding-inline-start:48px;\"><li dir=\"ltr\" style=\"list-style-type:disc;font-size:11pt;font-family:Arial,sans-serif;color:#000000;background-color:transparent;font-weight:400;font-style:normal;font-variant:normal;text-decoration:none;vertical-align:baseline;white-space:pre;\" aria-level=\"1\"><p dir=\"ltr\" style=\"line-height:1.38;margin-top:12pt;margin-bottom:0pt;\" role=\"presentation\"><span style=\"font-size:11pt;font-family:Arial,sans-serif;color:#000000;background-color:transparent;font-weight:400;font-style:normal;font-variant:normal;text-decoration:none;vertical-align:baseline;white-space:pre;white-space:pre-wrap;\">Well-maintained vehicles</span></p></li><li dir=\"ltr\" style=\"list-style-type:disc;font-size:11pt;font-family:Arial,sans-serif;color:#000000;background-color:transparent;font-weight:400;font-style:normal;font-variant:normal;text-decoration:none;vertical-align:baseline;white-space:pre;\" aria-level=\"1\"><p dir=\"ltr\" style=\"line-height:1.38;margin-top:0pt;margin-bottom:0pt;\" role=\"presentation\"><span style=\"font-size:11pt;font-family:Arial,sans-serif;color:#000000;background-color:transparent;font-weight:400;font-style:normal;font-variant:normal;text-decoration:none;vertical-align:baseline;white-space:pre;white-space:pre-wrap;\">Experienced drivers for highway travel</span></p></li><li dir=\"ltr\" style=\"list-style-type:disc;font-size:11pt;font-family:Arial,sans-serif;color:#000000;background-color:transparent;font-weight:400;font-style:normal;font-variant:normal;text-decoration:none;vertical-align:baseline;white-space:pre;\" aria-level=\"1\"><p dir=\"ltr\" style=\"line-height:1.38;margin-top:0pt;margin-bottom:0pt;\" role=\"presentation\"><span style=\"font-size:11pt;font-family:Arial,sans-serif;color:#000000;background-color:transparent;font-weight:400;font-style:normal;font-variant:normal;text-decoration:none;vertical-align:baseline;white-space:pre;white-space:pre-wrap;\">Flexible travel options</span></p></li><li dir=\"ltr\" style=\"list-style-type:disc;font-size:11pt;font-family:Arial,sans-serif;color:#000000;background-color:transparent;font-weight:400;font-style:normal;font-variant:normal;text-decoration:none;vertical-align:baseline;white-space:pre;\" aria-level=\"1\"><p dir=\"ltr\" style=\"line-height:1.38;margin-top:0pt;margin-bottom:12pt;\" role=\"presentation\"><span style=\"font-size:11pt;font-family:Arial,sans-serif;color:#000000;background-color:transparent;font-weight:400;font-style:normal;font-variant:normal;text-decoration:none;vertical-align:baseline;white-space:pre;white-space:pre-wrap;\">Safe and smooth journey</span></p></li></ul><p dir=\"ltr\" style=\"line-height:1.38;margin-top:12pt;margin-bottom:12pt;\"><span style=\"font-size:11pt;font-family:Arial,sans-serif;color:#000000;background-color:transparent;font-weight:400;font-style:normal;font-variant:normal;text-decoration:none;vertical-align:baseline;white-space:pre;white-space:pre-wrap;\">Long-distance travel can be tiring, but with the right service, it becomes enjoyable and relaxing.</span></p><h2 dir=\"ltr\" style=\"line-height:1.38;margin-top:18pt;margin-bottom:4pt;\"><span style=\"font-size:17pt;font-family:Arial,sans-serif;color:#000000;background-color:transparent;font-weight:700;font-style:normal;font-variant:normal;text-decoration:none;vertical-align:baseline;white-space:pre;white-space:pre-wrap;\">&nbsp;Group Travel Made Easy</span></h2><p dir=\"ltr\" style=\"line-height:1.38;margin-top:12pt;margin-bottom:12pt;\"><span style=\"font-size:11pt;font-family:Arial,sans-serif;color:#000000;background-color:transparent;font-weight:400;font-style:normal;font-variant:normal;text-decoration:none;vertical-align:baseline;white-space:pre;white-space:pre-wrap;\">Traveling with family or a group of friends is always fun, but it also requires proper planning. A good travel service provides vehicles like Tempo Travellers that are designed for group travel.</span></p><p dir=\"ltr\" style=\"line-height:1.38;margin-top:12pt;margin-bottom:12pt;\"><span style=\"font-size:11pt;font-family:Arial,sans-serif;color:#000000;background-color:transparent;font-weight:400;font-style:normal;font-variant:normal;text-decoration:none;vertical-align:baseline;white-space:pre;white-space:pre-wrap;\">Group travel benefits from:</span></p><ul style=\"margin-top:0;margin-bottom:0;padding-inline-start:48px;\"><li dir=\"ltr\" style=\"list-style-type:disc;font-size:11pt;font-family:Arial,sans-serif;color:#000000;background-color:transparent;font-weight:400;font-style:normal;font-variant:normal;text-decoration:none;vertical-align:baseline;white-space:pre;\" aria-level=\"1\"><p dir=\"ltr\" style=\"line-height:1.38;margin-top:12pt;margin-bottom:0pt;\" role=\"presentation\"><span style=\"font-size:11pt;font-family:Arial,sans-serif;color:#000000;background-color:transparent;font-weight:400;font-style:normal;font-variant:normal;text-decoration:none;vertical-align:baseline;white-space:pre;white-space:pre-wrap;\">Spacious seating</span></p></li><li dir=\"ltr\" style=\"list-style-type:disc;font-size:11pt;font-family:Arial,sans-serif;color:#000000;background-color:transparent;font-weight:400;font-style:normal;font-variant:normal;text-decoration:none;vertical-align:baseline;white-space:pre;\" aria-level=\"1\"><p dir=\"ltr\" style=\"line-height:1.38;margin-top:0pt;margin-bottom:0pt;\" role=\"presentation\"><span style=\"font-size:11pt;font-family:Arial,sans-serif;color:#000000;background-color:transparent;font-weight:400;font-style:normal;font-variant:normal;text-decoration:none;vertical-align:baseline;white-space:pre;white-space:pre-wrap;\">Comfortable journey for all passengers</span></p></li><li dir=\"ltr\" style=\"list-style-type:disc;font-size:11pt;font-family:Arial,sans-serif;color:#000000;background-color:transparent;font-weight:400;font-style:normal;font-variant:normal;text-decoration:none;vertical-align:baseline;white-space:pre;\" aria-level=\"1\"><p dir=\"ltr\" style=\"line-height:1.38;margin-top:0pt;margin-bottom:0pt;\" role=\"presentation\"><span style=\"font-size:11pt;font-family:Arial,sans-serif;color:#000000;background-color:transparent;font-weight:400;font-style:normal;font-variant:normal;text-decoration:none;vertical-align:baseline;white-space:pre;white-space:pre-wrap;\">Cost-effective travel</span></p></li><li dir=\"ltr\" style=\"list-style-type:disc;font-size:11pt;font-family:Arial,sans-serif;color:#000000;background-color:transparent;font-weight:400;font-style:normal;font-variant:normal;text-decoration:none;vertical-align:baseline;white-space:pre;\" aria-level=\"1\"><p dir=\"ltr\" style=\"line-height:1.38;margin-top:0pt;margin-bottom:12pt;\" role=\"presentation\"><span style=\"font-size:11pt;font-family:Arial,sans-serif;color:#000000;background-color:transparent;font-weight:400;font-style:normal;font-variant:normal;text-decoration:none;vertical-align:baseline;white-space:pre;white-space:pre-wrap;\">Better coordination</span></p></li></ul><p dir=\"ltr\" style=\"line-height:1.38;margin-top:12pt;margin-bottom:12pt;\"><span style=\"font-size:11pt;font-family:Arial,sans-serif;color:#000000;background-color:transparent;font-weight:400;font-style:normal;font-variant:normal;text-decoration:none;vertical-align:baseline;white-space:pre;white-space:pre-wrap;\">Choosing the right vehicle and service provider ensures that everyone in the group enjoys the journey together.</span></p><p><span id=\"docs-internal-guid-9b693bbb-7fff-9aca-4dee-d9b933f33365\"><br></span></p>', 'blogs/3t9jElmAR6y9PnZz7oQAgtYz9RUPtucQjlO2jUJC.png', 'Administrator', NULL, NULL, 'Travel has become an essential part of modern life. Whether it is for work, family trips, religious journeys, or leisure, people travel frequently and expect a smooth and comfortable experience. However, one of the most important decisions that can impact your journey is choosing the right travel service provider.', NULL, NULL, NULL, NULL, NULL, 'published', '2026-04-07 23:45:37', '2026-04-07 23:45:24', '2026-04-08 00:38:55');

-- --------------------------------------------------------

--
-- Table structure for table `bookings`
--

CREATE TABLE `bookings` (
  `id` bigint UNSIGNED NOT NULL,
  `customer_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `phone` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `address` text COLLATE utf8mb4_unicode_ci,
  `service_id` bigint UNSIGNED NOT NULL,
  `booking_date` date NOT NULL,
  `booking_time` time DEFAULT NULL,
  `notes` text COLLATE utf8mb4_unicode_ci,
  `status` enum('pending','confirmed','completed','cancelled') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` mediumtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` bigint NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `owner` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` bigint NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cars`
--

CREATE TABLE `cars` (
  `id` bigint UNSIGNED NOT NULL,
  `car_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `car_slug` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `price_per_day` decimal(10,2) NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `gallery_images` json DEFAULT NULL,
  `brand` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `model` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `year` int DEFAULT NULL,
  `fuel_type` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `transmission` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `seating_capacity` int DEFAULT NULL,
  `availability_status` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Available',
  `location` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `cars`
--

INSERT INTO `cars` (`id`, `car_name`, `car_slug`, `price_per_day`, `description`, `image`, `gallery_images`, `brand`, `model`, `year`, `fuel_type`, `transmission`, `seating_capacity`, `availability_status`, `location`, `created_at`, `updated_at`) VALUES
(1, 'wagnor', 'wagnor-1775469791', 1200.00, '<p>best car&nbsp;</p>', 'cars/WBjPIF2X8xO8VIvyVhyQ8ttNAhoyAv1yngRMsnkq.jpg', NULL, 'Suzuki', 'base', 2016, 'Petrol', 'Manual', 6, 'Available', 'bhubaneswar', '2026-04-06 04:33:12', '2026-04-06 04:33:12'),
(2, 'Innova', 'innova-1775471960', 2500.00, '<div class=\"Y3BBE\" data-sfc-cp=\"\" jsaction=\"rcuQ6b:&amp;t4dLpb_e|npT2md\" jscontroller=\"zcfIf\" data-sfc-root=\"c\" jsuid=\"t4dLpb_e\" data-sfc-cb=\"\" data-hveid=\"CAIQAA\" data-processed=\"true\" data-complete=\"true\" style=\"font-family: &quot;Google Sans&quot;, Arial, sans-serif; line-height: 24px; overflow-wrap: break-word; margin-block: 12px 16px; color: rgb(10, 10, 10);\">in two distinct models: the rugged, diesel-only&nbsp;<span class=\"Yjhzub\" jsaction=\"\" jscontroller=\"zYmgkd\" data-sfc-root=\"c\" jsuid=\"t4dLpb_i\" data-sfc-cb=\"\" data-complete=\"true\" data-processed=\"true\" style=\"font-weight: 700;\">Innova Crysta</span>&nbsp;and the modern, hybrid-powered&nbsp;<span class=\"Yjhzub\" jsaction=\"\" jscontroller=\"zYmgkd\" data-sfc-root=\"c\" jsuid=\"t4dLpb_j\" data-sfc-cb=\"\" data-processed=\"true\" data-complete=\"true\" style=\"font-weight: 700;\">Innova Hycross</span>.<span jsuid=\"t4dLpb_k\" class=\"uJ19be notranslate\" jsaction=\"rcuQ6b:&amp;t4dLpb_k|npT2md\" jscontroller=\"udAs2b\" data-sfc-root=\"c\" data-wiz-uids=\"t4dLpb_l,t4dLpb_m\" data-sfc-cb=\"\" data-complete=\"true\" data-processed=\"true\"><span class=\"vKEkVd\" data-animation-atomic=\"\" data-wiz-attrbind=\"class=t4dLpb_k/TKHnVd\" data-sae=\"\" style=\"position: relative; text-wrap-mode: nowrap;\"><span aria-hidden=\"true\">&nbsp;</span><button jsuid=\"t4dLpb_m\" tabindex=\"0\" data-amic=\"true\" data-icl-uuid=\"2bfd7768-020f-4b6d-a199-23ee1355c4e8\" aria-label=\"Autocar India (+1) – View related links\" class=\"rBl3me IWyTpf pjvauc\" jsaction=\"click:&amp;t4dLpb_k|S9kKve;mouseenter:&amp;t4dLpb_k|sbHm2b;mouseleave:&amp;t4dLpb_k|Tx5Rb\" data-wiz-attrbind=\"disabled=t4dLpb_k/C5gNJc;aria-label=t4dLpb_k/bOjMyf;class=t4dLpb_k/UpSNec\" data-ved=\"2ahUKEwi5rr-fhNmTAxUNRWcHHXN-OOEQye0OegQIAhAB\" data-hveid=\"CAIQAQ\" style=\"margin-right: 6px; background-color: rgb(233, 235, 240); border-width: initial; border-style: none; border-color: initial; border-radius: 20px; align-items: center; overflow: hidden; position: relative; max-inline-size: 250px; vertical-align: text-top; height: 20px; padding: 0px 0px 0px 3px; width: 20px; block-size: 20px; inline-size: auto; padding-block: 3px; outline: 0px;\"><div class=\"Fwa2Od\" data-animation-skip=\"\" jsaction=\"\" jscontroller=\"Pwlgo\" data-sfc-root=\"c\" jsuid=\"t4dLpb_n\" data-sfc-cb=\"\" data-ved=\"2ahUKEwi5rr-fhNmTAxUNRWcHHXN-OOEQ3s0SegQIAhAC\" data-complete=\"true\" style=\"align-items: center; display: flex; height: 14px; overflow: hidden; width: 98.75px;\"><img id=\"img-HI3TabmwHY2KnesP8_zhiQ4_1\" class=\"lXbsme\" src=\"data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAADAAAAAwCAYAAABXAvmHAAAFy0lEQVRogdWZXYsbZRTHf/8xhBjDumykruuwyDqI1rXWVm+q+G5BEUFFRfDGj+GF+AEEv4eCCF56ISK1qHihXpSqqYjEUnSziJSyxjh/L2Ymb5tM5knq24FlTjZznuf8n/P6nMD/nLSKcC9OAG+BtoB6iKzxQKjb7nYurqJDbRVhIDJsCe4F1kIEZV3Jj+9fBfA01suIFwEwI5sW/PiTKR4+7sXJx+1u541lFYiWFQTA7CIfGX4ed0iNnrazz1M8sAkcW0WFVS1wt9ARFhyEpJk8sGnTWEWBVYP4ArAObCy1gBlYDATXA4N2t5OGLrGUBXpxEmX70xIrnKCIch0exHwPfB+6xCoxUBOs4bD0OU3KdHgIsb2UEkvu+zDwBFBfzQmHB/gK8Avw0bILBJHtTeNjAF41k2XUsmkUrhlCS20u6QhZ+otWM0BGhhaiwRIeEQygFyctoJ2nz6tDpi54BHg9VDQYgO3HMUkh67GyOosff87jhbG9VFELNpnEE+AdUASgsSiexU8/Z/IiIgMQnJKDXbgXJz8BLQKbt0WUd6cp0Ab67W6nX0WusgV6cVID6rabkoa5P3MBHeKxUwOSBpia5aHFCveZ4gt3ftT2eeDbKnqFxEAdaEpqMgZ8nmvkyqeYAWIgNOFOs3ibCPyYpJ2qSoUAOG38Zg5koeUk9YHLiIu2L1fRRSICPQfcXlWpEADrQgkszjw5ZQBMR9J+WRaa5GmCm704qRTQIQA2gAQWZ54xAFeMO8B+FRfKuRboOnDzqgHYi2/dAm5ySNts9oGOpNcwHwCDSmKmBhwFPVPl/WoWsE4DiXLfr+BCKeIi5jOgj/gDGFQtauAbbO64agAkPwmj6lvRhbqIz9vdTt+mD1kmKt6bxyNFoCMSR6voVrEO6FFMc5ji5+T+Mb4PfAd8mIn7wOhXcKukDozz2zabvTips+CmVgqgFyd14wbQsFyr1BZkdJCDGGT/5wC8B4orytfAYO2SjV0uZTMoaHc7EzqWupBNQ2gNaOAR2Aox0Gf85KwrkKXS4r0FfCRUR+wCRdc7U9dSCwh2bR6QiKamCYuoC/5tbKEvjC/Lejg/5EWxF1lG8BLSAPh63oulAIw3Jd1TLDrSp9QFUpszkn4cW+rnvOscYNcmxizla93ibOpR6DoAJuKh3ALSJnCcqRMrb+CE4BPwEEC729kD9vbiZCAJ43qhZFlAC+1oBCDK/6oB6MXJLnAHefUNIcObQmkeeBEmRS72q9wBGzeE7uzFyVPAmRzfREGcu5jxcWVT50P+Ojf3S5GyE1qDbIyYuctwaFork5/DbwEnDGeZEYZzAQidzIUPAVhQByJg3WTKjz8LxQL5TeC+vAs4pMt8C5inhTcIyz5/B+0YtnPLHipoh7TrxbeuYbWAr4yLC8y/RrZTZan0PuBn4NJ4MTvsHlbL8hZinTmX7Cr3gZCpRBkvibyIxmSxNaHz4QAVx4VeBWqSQu4LfxdF+X36BezjZAOF0ZczBDaA28pWDMki1S4xFbpU2HXWVpRbALhhEYB/0oVGPEcRN5YC6N2cnALuwsRlAGaCMqms1CYd52WlkD1n8QE7NJV1s7u9OKkXg+DJNCpOGDYXZc4JVzGp5VTSO0CqrFLmF58JIXKFo5x/DqiL0YxpkTsax4JToE+L76bqgE/Oq74Tb40XLynNc/TbQB/TB0dIYDNVR9K8KkfAU7YjRKW+KOe3gfuBt+YA4DRTUV6B+sCVdrfzfojQXpx0JMWuOH3IaQfYZvSjer8GsB8nG8CGoZU3UKWrTJqXA+DXEOUBanAphXUWuM0UX/ymdi/wA/BD4SrZzMe0hBZ2i1MDrIMIBwO4RlwSXA7MSJFxAWCLHA0NcQz0/LUSzprHtNwIGsL405z9Hb8bCuAg9Xt1qVkjOtHPf/yWNVy+lBfPAvvA2VoO8RwCpG+G+i0kFedzDjgfCgCpA7yHuJCpMIr3CnwX+DJ4z/8i/QVSlaD/AoesBAAAAABJRU5ErkJggg==\" alt=\"Autocar India\" data-deferred=\"3\" data-imglogged=\"true\" data-aatf=\"1\" data-imgprocessed=\"true\" style=\"background: none 0% 0% / auto repeat scroll padding-box border-box rgb(240, 242, 245); border-radius: 20px; height: 12px; margin-right: 4px; width: 12px; flex-shrink: 0;\"><span class=\"wJwe6c\" style=\"color: rgb(86, 89, 94); font-size: 11px; line-height: 1.45; display: flex; overflow: hidden; min-width: 0px;\"><span class=\"iFMVXd\" style=\"overflow: hidden; text-overflow: ellipsis; min-width: 0px;\">Autocar India</span><span class=\"IjM6od\" style=\"flex-shrink: 0;\">&nbsp;+1</span></span></div></button></span></span></div><div class=\"Fsg96\" data-sfc-cp=\"\" jsaction=\"rcuQ6b:&amp;t4dLpb_q|npT2md\" jscontroller=\"KHhJQ\" data-sfc-root=\"c\" jsuid=\"t4dLpb_q\" data-sfc-cb=\"\" data-complete=\"true\" data-processed=\"true\" style=\"color: rgb(10, 10, 10); font-family: &quot;Google Sans&quot;, Arial, sans-serif; font-size: 14px;\"></div><div class=\"otQkpb\" aria-level=\"3\" role=\"heading\" data-animation-nesting=\"\" data-sfc-cp=\"\" jsaction=\"\" jscontroller=\"a7qCn\" data-sfc-root=\"c\" jsuid=\"t4dLpb_r\" data-sfc-cb=\"\" data-complete=\"true\" data-processed=\"true\" data-sae=\"\" style=\"margin-block: 24px 12px; font-family: &quot;Google Sans&quot;, Arial, sans-serif; font-size: 20px; font-weight: 600; line-height: 28px; color: rgb(10, 10, 10);\"><span class=\"Yjhzub\" jsaction=\"\" jscontroller=\"zYmgkd\" data-sfc-root=\"c\" jsuid=\"t4dLpb_s\" data-sfc-cb=\"\" data-complete=\"true\">Core Models Comparison (2026)</span><span jsuid=\"t4dLpb_t\" class=\"txxDge notranslate\" jsaction=\"rcuQ6b:&amp;t4dLpb_t|npT2md\" jscontroller=\"udAs2b\" data-sfc-root=\"c\" data-wiz-uids=\"t4dLpb_u,t4dLpb_v\" data-sfc-cb=\"\" data-complete=\"true\" style=\"visibility: hidden;\"><span class=\"vKEkVd\" data-animation-atomic=\"\" data-wiz-attrbind=\"class=t4dLpb_t/TKHnVd\" data-sae=\"\" style=\"position: relative; text-wrap-mode: nowrap;\"><span aria-hidden=\"true\"></span><button jsuid=\"t4dLpb_v\" tabindex=\"0\" data-amic=\"true\" data-icl-uuid=\"3eb70915-b8a7-46de-aa89-ea98de3af40a\" aria-label=\"View related links\" class=\"rBl3me\" jsaction=\"click:&amp;t4dLpb_t|S9kKve;mouseenter:&amp;t4dLpb_t|sbHm2b;mouseleave:&amp;t4dLpb_t|Tx5Rb\" data-wiz-attrbind=\"disabled=t4dLpb_t/C5gNJc;aria-label=t4dLpb_t/bOjMyf;class=t4dLpb_t/UpSNec\" data-ved=\"2ahUKEwi5rr-fhNmTAxUNRWcHHXN-OOEQye0OegQIAxAA\" data-hveid=\"CAMQAA\" style=\"margin-right: 6px; background-color: rgb(233, 235, 240); border-width: initial; border-style: none; border-color: initial; border-radius: 10px; height: 20px; padding: 0px; width: 20px; outline: 0px;\"><span class=\"wiMplc ofC0Ud\" style=\"color: rgb(86, 89, 94); display: inline-block; transform: rotate(135deg);\"><svg style=\"margin-top: 3px;\" fill=\"currentColor\" width=\"12px\" height=\"12px\" focusable=\"false\" xmlns=\"http://www.w3.org/2000/svg\" viewBox=\"0 0 24 24\"><path d=\"M3.9 12c0-1.71 1.39-3.1 3.1-3.1h4V7H7c-2.76 0-5 2.24-5 5s2.24 5 5 5h4v-1.9H7c-1.71 0-3.1-1.39-3.1-3.1zM8 13h8v-2H8v2zm9-6h-4v1.9h4c1.71 0 3.1 1.39 3.1 3.1s-1.39 3.1-3.1 3.1h-4V17h4c2.76 0 5-2.24 5-5s-2.24-5-5-5z\"></path></svg></span></button></span></span></div><div class=\"Fsg96\" data-sfc-cp=\"\" jsaction=\"rcuQ6b:&amp;t4dLpb_w|npT2md\" jscontroller=\"KHhJQ\" data-sfc-root=\"c\" jsuid=\"t4dLpb_w\" data-sfc-cb=\"\" data-complete=\"true\" data-processed=\"true\" style=\"color: rgb(10, 10, 10); font-family: &quot;Google Sans&quot;, Arial, sans-serif; font-size: 14px;\"></div><div class=\"Fv6NCb\" jsuid=\"t4dLpb_x\" data-sfc-cp=\"\" jsaction=\"rcuQ6b:&amp;t4dLpb_x|npT2md\" jscontroller=\"kbUand\" data-sfc-root=\"c\" data-sfc-cb=\"\" data-ved=\"2ahUKEwi5rr-fhNmTAxUNRWcHHXN-OOEQ-q4QegQIBBAA\" data-complete=\"true\" data-processed=\"true\" style=\"overflow-x: auto; margin-block: 16px 24px; scrollbar-width: none; inline-size: calc(100% + 20px); padding-inline-end: 24px; color: rgb(10, 10, 10); font-family: &quot;Google Sans&quot;, Arial, sans-serif; font-size: 14px;\"><table class=\"NRefec\" data-animation-nesting=\"\" data-sae=\"\" style=\"border: none; table-layout: auto; width: 648px;\"><tbody><tr class=\"cZCYO\" data-sfc-cp=\"\" jsaction=\"\" jscontroller=\"OkanJc\" data-sfc-root=\"c\" jsuid=\"t4dLpb_y\" data-sfc-cb=\"\" data-complete=\"true\"><th class=\"iry6k\" colspan=\"undefined\" data-sfc-cp=\"\" jsaction=\"\" jscontroller=\"uuu13\" data-sfc-root=\"c\" jsuid=\"t4dLpb_z\" data-sfc-cb=\"\" data-complete=\"true\" style=\"border-bottom-color: rgb(220, 223, 229); min-width: 4em; vertical-align: top; line-height: 22px; letter-spacing: 0px; padding: 8px 16px 8px 0px; text-align: left;\">Feature<span jsuid=\"t4dLpb_10\" class=\"uJ19be notranslate\" jsaction=\"rcuQ6b:&amp;t4dLpb_10|npT2md\" jscontroller=\"udAs2b\" data-sfc-root=\"c\" data-wiz-uids=\"t4dLpb_11,t4dLpb_12\" data-sfc-cb=\"\" data-complete=\"true\"><span class=\"vKEkVd\" data-animation-atomic=\"\" data-wiz-attrbind=\"class=t4dLpb_10/TKHnVd\" data-sae=\"\" style=\"position: relative; text-wrap-mode: nowrap;\"><span aria-hidden=\"true\">&nbsp;</span><button jsuid=\"t4dLpb_12\" tabindex=\"0\" data-amic=\"true\" data-icl-uuid=\"1d023c8e-2ab3-4a5e-9526-18ac9b90518c\" aria-label=\"View related links\" class=\"rBl3me\" jsaction=\"click:&amp;t4dLpb_10|S9kKve;mouseenter:&amp;t4dLpb_10|sbHm2b;mouseleave:&amp;t4dLpb_10|Tx5Rb\" data-wiz-attrbind=\"disabled=t4dLpb_10/C5gNJc;aria-label=t4dLpb_10/bOjMyf;class=t4dLpb_10/UpSNec\" data-ved=\"2ahUKEwi5rr-fhNmTAxUNRWcHHXN-OOEQye0OegQIBBAB\" data-hveid=\"CAQQAQ\" style=\"margin-right: 6px; background-color: rgb(233, 235, 240); border-width: initial; border-style: none; border-color: initial; border-radius: 10px; height: 20px; padding: 0px; width: 20px; outline: 0px;\"><span class=\"wiMplc ofC0Ud\" style=\"color: rgb(86, 89, 94); display: inline-block; transform: rotate(135deg);\"><svg style=\"margin-top: 3px;\" fill=\"currentColor\" width=\"12px\" height=\"12px\" focusable=\"false\" xmlns=\"http://www.w3.org/2000/svg\" viewBox=\"0 0 24 24\"><path d=\"M3.9 12c0-1.71 1.39-3.1 3.1-3.1h4V7H7c-2.76 0-5 2.24-5 5s2.24 5 5 5h4v-1.9H7c-1.71 0-3.1-1.39-3.1-3.1zM8 13h8v-2H8v2zm9-6h-4v1.9h4c1.71 0 3.1 1.39 3.1 3.1s-1.39 3.1-3.1 3.1h-4V17h4c2.76 0 5-2.24 5-5s-2.24-5-5-5z\"></path></svg></span></button></span></span></th><th class=\"iry6k\" colspan=\"undefined\" data-sfc-cp=\"\" jsaction=\"\" jscontroller=\"uuu13\" data-sfc-root=\"c\" jsuid=\"t4dLpb_13\" data-sfc-cb=\"\" data-complete=\"true\" style=\"border-bottom-color: rgb(220, 223, 229); min-width: 4em; vertical-align: top; line-height: 22px; letter-spacing: 0px; padding: 8px 16px 8px 0px; text-align: left;\"><span class=\"Yjhzub\" jsaction=\"\" jscontroller=\"zYmgkd\" data-sfc-root=\"c\" jsuid=\"t4dLpb_14\" data-sfc-cb=\"\" data-complete=\"true\">Innova Hycross</span></th><th class=\"iry6k\" colspan=\"undefined\" data-sfc-cp=\"\" jsaction=\"\" jscontroller=\"uuu13\" data-sfc-root=\"c\" jsuid=\"t4dLpb_15\" data-sfc-cb=\"\" data-complete=\"true\" style=\"border-bottom-color: rgb(220, 223, 229); min-width: 4em; vertical-align: top; line-height: 22px; letter-spacing: 0px; padding: 8px 0px; text-align: left;\"><span class=\"Yjhzub\" jsaction=\"\" jscontroller=\"zYmgkd\" data-sfc-root=\"c\" jsuid=\"t4dLpb_16\" data-sfc-cb=\"\" data-complete=\"true\">Innova Crysta</span></th></tr><tr class=\"cZCYO\" data-sfc-cp=\"\" jsaction=\"\" jscontroller=\"OkanJc\" data-sfc-root=\"c\" jsuid=\"t4dLpb_1c\" data-sfc-cb=\"\" data-complete=\"true\"><td class=\"cOeeGf\" colspan=\"undefined\" data-sfc-cp=\"\" jsaction=\"\" jscontroller=\"QYassd\" data-sfc-root=\"c\" jsuid=\"t4dLpb_1d\" data-sfc-cb=\"\" data-complete=\"true\" style=\"border-bottom-color: rgb(220, 223, 229); min-width: 4em; vertical-align: top; line-height: 22px; letter-spacing: 0px; padding: 12px 16px 12px 0px;\"><span class=\"Yjhzub\" jsaction=\"\" jscontroller=\"zYmgkd\" data-sfc-root=\"c\" jsuid=\"t4dLpb_1e\" data-sfc-cb=\"\" data-complete=\"true\" style=\"font-weight: 700;\">Engine</span></td><td class=\"cOeeGf\" colspan=\"undefined\" data-sfc-cp=\"\" jsaction=\"\" jscontroller=\"QYassd\" data-sfc-root=\"c\" jsuid=\"t4dLpb_1f\" data-sfc-cb=\"\" data-complete=\"true\" style=\"border-bottom-color: rgb(220, 223, 229); min-width: 4em; vertical-align: top; line-height: 22px; letter-spacing: 0px; padding: 12px 16px 12px 0px;\">2.0L Petrol / Petrol-Hybrid</td><td class=\"cOeeGf\" colspan=\"undefined\" data-sfc-cp=\"\" jsaction=\"\" jscontroller=\"QYassd\" data-sfc-root=\"c\" jsuid=\"t4dLpb_1g\" data-sfc-cb=\"\" data-complete=\"true\" style=\"border-bottom-color: rgb(220, 223, 229); min-width: 4em; vertical-align: top; line-height: 22px; letter-spacing: 0px; padding: 12px 0px;\">2.4L Diesel</td></tr><tr class=\"cZCYO\" data-sfc-cp=\"\" jsaction=\"\" jscontroller=\"OkanJc\" data-sfc-root=\"c\" jsuid=\"t4dLpb_1h\" data-sfc-cb=\"\" data-complete=\"true\"><td class=\"cOeeGf\" colspan=\"undefined\" data-sfc-cp=\"\" jsaction=\"\" jscontroller=\"QYassd\" data-sfc-root=\"c\" jsuid=\"t4dLpb_1i\" data-sfc-cb=\"\" data-complete=\"true\" style=\"border-bottom-color: rgb(220, 223, 229); min-width: 4em; vertical-align: top; line-height: 22px; letter-spacing: 0px; padding: 12px 16px 12px 0px;\"><span class=\"Yjhzub\" jsaction=\"\" jscontroller=\"zYmgkd\" data-sfc-root=\"c\" jsuid=\"t4dLpb_1j\" data-sfc-cb=\"\" data-complete=\"true\" style=\"font-weight: 700;\">Transmission</span></td><td class=\"cOeeGf\" colspan=\"undefined\" data-sfc-cp=\"\" jsaction=\"\" jscontroller=\"QYassd\" data-sfc-root=\"c\" jsuid=\"t4dLpb_1k\" data-sfc-cb=\"\" data-complete=\"true\" style=\"border-bottom-color: rgb(220, 223, 229); min-width: 4em; vertical-align: top; line-height: 22px; letter-spacing: 0px; padding: 12px 16px 12px 0px;\">Automatic (CVT / e-CVT)</td><td class=\"cOeeGf\" colspan=\"undefined\" data-sfc-cp=\"\" jsaction=\"\" jscontroller=\"QYassd\" data-sfc-root=\"c\" jsuid=\"t4dLpb_1l\" data-sfc-cb=\"\" data-complete=\"true\" style=\"border-bottom-color: rgb(220, 223, 229); min-width: 4em; vertical-align: top; line-height: 22px; letter-spacing: 0px; padding: 12px 0px;\">5-Speed Manual</td></tr><tr class=\"cZCYO\" data-sfc-cp=\"\" jsaction=\"\" jscontroller=\"OkanJc\" data-sfc-root=\"c\" jsuid=\"t4dLpb_1m\" data-sfc-cb=\"\" data-complete=\"true\"><td class=\"cOeeGf\" colspan=\"undefined\" data-sfc-cp=\"\" jsaction=\"\" jscontroller=\"QYassd\" data-sfc-root=\"c\" jsuid=\"t4dLpb_1n\" data-sfc-cb=\"\" data-complete=\"true\" style=\"border-bottom-color: rgb(220, 223, 229); min-width: 4em; vertical-align: top; line-height: 22px; letter-spacing: 0px; padding: 12px 16px 12px 0px;\"><span class=\"Yjhzub\" jsaction=\"\" jscontroller=\"zYmgkd\" data-sfc-root=\"c\" jsuid=\"t4dLpb_1o\" data-sfc-cb=\"\" data-complete=\"true\" style=\"font-weight: 700;\">Mileage (Claimed)</span></td><td class=\"cOeeGf\" colspan=\"undefined\" data-sfc-cp=\"\" jsaction=\"\" jscontroller=\"QYassd\" data-sfc-root=\"c\" jsuid=\"t4dLpb_1p\" data-sfc-cb=\"\" data-complete=\"true\" style=\"border-bottom-color: rgb(220, 223, 229); min-width: 4em; vertical-align: top; line-height: 22px; letter-spacing: 0px; padding: 12px 16px 12px 0px;\">16.13 - 23.24 kmpl</td><td class=\"cOeeGf\" colspan=\"undefined\" data-sfc-cp=\"\" jsaction=\"\" jscontroller=\"QYassd\" data-sfc-root=\"c\" jsuid=\"t4dLpb_1q\" data-sfc-cb=\"\" data-complete=\"true\" style=\"border-bottom-color: rgb(220, 223, 229); min-width: 4em; vertical-align: top; line-height: 22px; letter-spacing: 0px; padding: 12px 0px;\">15.6 kmpl</td></tr><tr class=\"cZCYO\" data-sfc-cp=\"\" jsaction=\"\" jscontroller=\"OkanJc\" data-sfc-root=\"c\" jsuid=\"t4dLpb_1r\" data-sfc-cb=\"\" data-complete=\"true\"><td class=\"cOeeGf\" colspan=\"undefined\" data-sfc-cp=\"\" jsaction=\"\" jscontroller=\"QYassd\" data-sfc-root=\"c\" jsuid=\"t4dLpb_1s\" data-sfc-cb=\"\" data-complete=\"true\" style=\"border-bottom-color: rgb(220, 223, 229); min-width: 4em; vertical-align: top; line-height: 22px; letter-spacing: 0px; padding: 12px 16px 12px 0px;\"><span class=\"Yjhzub\" jsaction=\"\" jscontroller=\"zYmgkd\" data-sfc-root=\"c\" jsuid=\"t4dLpb_1t\" data-sfc-cb=\"\" data-complete=\"true\" style=\"font-weight: 700;\">Platform</span></td><td class=\"cOeeGf\" colspan=\"undefined\" data-sfc-cp=\"\" jsaction=\"\" jscontroller=\"QYassd\" data-sfc-root=\"c\" jsuid=\"t4dLpb_1u\" data-sfc-cb=\"\" data-complete=\"true\" style=\"border-bottom-color: rgb(220, 223, 229); min-width: 4em; vertical-align: top; line-height: 22px; letter-spacing: 0px; padding: 12px 16px 12px 0px;\">Monocoque (Front-Wheel Drive)</td><td class=\"cOeeGf\" colspan=\"undefined\" data-sfc-cp=\"\" jsaction=\"\" jscontroller=\"QYassd\" data-sfc-root=\"c\" jsuid=\"t4dLpb_1v\" data-sfc-cb=\"\" data-complete=\"true\" style=\"border-bottom-color: rgb(220, 223, 229); min-width: 4em; vertical-align: top; line-height: 22px; letter-spacing: 0px; padding: 12px 0px;\">Ladder-Frame (Rear-Wheel Drive)</td></tr><tr class=\"cZCYO\" data-sfc-cp=\"\" jsaction=\"\" jscontroller=\"OkanJc\" data-sfc-root=\"c\" jsuid=\"t4dLpb_1w\" data-sfc-cb=\"\" data-complete=\"true\"><td class=\"cOeeGf\" colspan=\"undefined\" data-sfc-cp=\"\" jsaction=\"\" jscontroller=\"QYassd\" data-sfc-root=\"c\" jsuid=\"t4dLpb_1x\" data-sfc-cb=\"\" data-complete=\"true\" style=\"border-bottom: none; min-width: 4em; vertical-align: top; line-height: 22px; letter-spacing: 0px; padding: 12px 16px 12px 0px;\"><span class=\"Yjhzub\" jsaction=\"\" jscontroller=\"zYmgkd\" data-sfc-root=\"c\" jsuid=\"t4dLpb_1y\" data-sfc-cb=\"\" data-complete=\"true\" style=\"font-weight: 700;\">Key Features</span></td><td class=\"cOeeGf\" colspan=\"undefined\" data-sfc-cp=\"\" jsaction=\"\" jscontroller=\"QYassd\" data-sfc-root=\"c\" jsuid=\"t4dLpb_1z\" data-sfc-cb=\"\" data-complete=\"true\" style=\"border-bottom: none; min-width: 4em; vertical-align: top; line-height: 22px; letter-spacing: 0px; padding: 12px 16px 12px 0px;\">Panoramic Sunroof, ADAS, Ventilated Seats</td><td class=\"cOeeGf\" colspan=\"undefined\" data-sfc-cp=\"\" jsaction=\"\" jscontroller=\"QYassd\" data-sfc-root=\"c\" jsuid=\"t4dLpb_20\" data-sfc-cb=\"\" data-complete=\"true\" aria-owns=\"action-menu-parent-container\" style=\"border-bottom: none; min-width: 4em; vertical-align: top; line-height: 22px; letter-spacing: 0px; padding: 12px 0px;\">7 Airbags, 8-inch Touchscreen, Eco/Power modes</td></tr></tbody></table></div>', 'cars/lMLpnM9cxS7mLVakTq7YT5pTN9L0mrXIkBA67w1Z.webp', '[\"cars/gallery/OuBAhwOpC5BDk5GyQYv5JrnBCK92weNNbWb7Ua8b.webp\"]', 'Toytota', 'base', 2020, 'Diesel', 'Manual', 9, 'Available', 'bhubaneswar', '2026-04-06 05:09:21', '2026-04-06 05:09:21');

-- --------------------------------------------------------

--
-- Table structure for table `car_bookings`
--

CREATE TABLE `car_bookings` (
  `id` bigint UNSIGNED NOT NULL,
  `car_id` bigint UNSIGNED NOT NULL,
  `customer_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `customer_email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `customer_phone` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `pickup_date` date NOT NULL,
  `dropoff_date` date NOT NULL,
  `total_days` int NOT NULL,
  `price_per_day` decimal(10,2) NOT NULL,
  `total_amount` decimal(10,2) NOT NULL,
  `pickup_location` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `dropoff_location` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `booking_status` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Pending',
  `payment_status` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Pending',
  `special_request` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `chatbot_leads`
--

CREATE TABLE `chatbot_leads` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `phone` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `message` text COLLATE utf8mb4_unicode_ci,
  `status` enum('pending','contacted') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `contact_messages`
--

CREATE TABLE `contact_messages` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `phone` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `service_interest` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `message` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` enum('pending','contacted','cold','spam') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint UNSIGNED NOT NULL,
  `uuid` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `galleries`
--

CREATE TABLE `galleries` (
  `id` bigint UNSIGNED NOT NULL,
  `image_path` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `galleries`
--

INSERT INTO `galleries` (`id`, `image_path`, `created_at`, `updated_at`) VALUES
(9, 'gallery/mSqmY1j5mUQADFZRGkW4RUYrx0KYP2aeS2mYSEPH.jpg', '2026-04-08 01:01:50', '2026-04-08 01:01:50'),
(10, 'gallery/xaPdB631DM4LdqQma66KmwbLyglhNfrUEmuBpF7B.jpg', '2026-04-08 01:01:50', '2026-04-08 01:01:50'),
(11, 'gallery/RQK3fUrMcey2KP5D5UEZuGhWCGdfSBHUonBbRX8g.jpg', '2026-04-08 01:01:50', '2026-04-08 01:01:50'),
(12, 'gallery/V4rmkWxjRJlCY7wEkxdViQ7FRwREhnaFWt03DZHT.jpg', '2026-04-08 01:01:50', '2026-04-08 01:01:50'),
(13, 'gallery/ec6Ictoe8ZfmZcMfSM5BTA089n59inH1JhcUzCh7.jpg', '2026-04-08 01:01:50', '2026-04-08 01:01:50'),
(14, 'gallery/eQoDwXHEriMdYIc6mjeH7Y6SpZ3lic71meI7Ujn4.jpg', '2026-04-08 01:01:50', '2026-04-08 01:01:50'),
(15, 'gallery/aAyHX8KS4pyhhnIYbHLRN0soavNPRK0F8x71F7KV.jpg', '2026-04-08 01:01:50', '2026-04-08 01:01:50'),
(16, 'gallery/RNVxyZrPnlw5sYG1eMEFZ9Iege1NSpmuBDtDKqFS.png', '2026-04-08 01:01:50', '2026-04-08 01:01:50'),
(17, 'gallery/dqbYPpkjDi81MEy9qWJpzXyw2KnnJmyRQmLeBxoO.jpg', '2026-04-08 01:04:21', '2026-04-08 01:04:21'),
(18, 'gallery/rRByhWPTiXiCMTDWtWcWxZDzHOG2QOdAbCFsP6a9.jpg', '2026-04-08 01:04:21', '2026-04-08 01:04:21'),
(19, 'gallery/fBO77DLMiRQeFp92AzpbHOKo4qPtsI9Ww66DiiUb.jpg', '2026-04-08 01:04:21', '2026-04-08 01:04:21');

-- --------------------------------------------------------

--
-- Table structure for table `inquiries`
--

CREATE TABLE `inquiries` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `phone` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `service_id` bigint UNSIGNED DEFAULT NULL,
  `message` text COLLATE utf8mb4_unicode_ci,
  `status` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `jobs`
--

CREATE TABLE `jobs` (
  `id` bigint UNSIGNED NOT NULL,
  `queue` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `attempts` tinyint UNSIGNED NOT NULL,
  `reserved_at` int UNSIGNED DEFAULT NULL,
  `available_at` int UNSIGNED NOT NULL,
  `created_at` int UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `job_batches`
--

CREATE TABLE `job_batches` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `total_jobs` int NOT NULL,
  `pending_jobs` int NOT NULL,
  `failed_jobs` int NOT NULL,
  `failed_job_ids` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `options` mediumtext COLLATE utf8mb4_unicode_ci,
  `cancelled_at` int DEFAULT NULL,
  `created_at` int NOT NULL,
  `finished_at` int DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int UNSIGNED NOT NULL,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '0001_01_01_000000_create_users_table', 1),
(2, '0001_01_01_000001_create_cache_table', 1),
(3, '0001_01_01_000002_create_jobs_table', 1),
(4, '2026_04_06_051207_add_is_active_to_users_table', 2),
(5, '2026_04_06_052116_create_blogs_table', 3),
(6, '2026_04_06_053235_create_galleries_table', 4),
(7, '2026_04_06_060631_create_contact_messages_table', 5),
(8, '2026_04_06_064602_create_chatbot_leads_table', 6),
(9, '2026_04_06_065401_create_services_table', 7),
(10, '2026_04_06_091329_create_bookings_table', 8),
(11, '2026_04_06_091354_add_duration_to_services_table', 8),
(12, '2026_04_06_095134_create_cars_table', 9),
(13, '2026_04_06_095204_create_car_bookings_table', 9),
(14, '2026_04_08_053600_create_inquiries_table', 10);

-- --------------------------------------------------------

--
-- Table structure for table `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `services`
--

CREATE TABLE `services` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `short_description` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `full_description` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `price_details` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `duration` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `image_path` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `services`
--

INSERT INTO `services` (`id`, `name`, `slug`, `short_description`, `full_description`, `price_details`, `duration`, `image_path`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'konark tour', 'konark-tour-69d35d14efce1', 'visit konark', '<p>fghfghfghfghfgh</p>', '2000', NULL, 'services/ZvYn9UhlKbyWW6Klhtw1ocRIWCg3ZFUObf7Xc3xf.jpg', 1, '2026-04-06 01:43:24', '2026-04-08 00:38:15');

-- --------------------------------------------------------

--
-- Table structure for table `sessions`
--

CREATE TABLE `sessions` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` text COLLATE utf8mb4_unicode_ci,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `last_activity` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('moL84RrenbiaFsCzkOlY9XBcEljO69cdjpn6im35', 1, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/146.0.0.0 Safari/537.36', 'eyJfdG9rZW4iOiJvVWt3SVFSQklOMllpSnN1d2d0YWIxRE0zcHJ5TENVaWdrazVkcWhDIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwXC9hZG1pblwvY29udGFjdC1tZXNzYWdlcyIsInJvdXRlIjoiYWRtaW4uY29udGFjdC1tZXNzYWdlcy5pbmRleCJ9LCJfZmxhc2giOnsib2xkIjpbXSwibmV3IjpbXX0sImxvZ2luX3dlYl81OWJhMzZhZGRjMmIyZjk0MDE1ODBmMDE0YzdmNThlYTRlMzA5ODlkIjoxfQ==', 1775711300),
('Sd1chnMMZpXUlY5WjL5x0GoORHDGBB4vgryJ0TPk', NULL, '127.0.0.1', 'Mozilla/5.0 (iPhone; CPU iPhone OS 18_5 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/18.5 Mobile/15E148 Safari/604.1', 'eyJfdG9rZW4iOiJkSlRKMnJKNFh6a1pNREFib0VSSjZ5UHY3MWd0TEp2cTA5S2pRbWdIIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwIiwicm91dGUiOm51bGx9LCJfZmxhc2giOnsib2xkIjpbXSwibmV3IjpbXX19', 1775707989);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`, `is_active`) VALUES
(1, 'Administrator', 'admin@jtour.com', NULL, '$2y$12$579di6obqyzLdUt8c9z0Quo5ga2BNApMG81YxqjfTpbGRZhUm6xfi', 'hLe8EIdvybEfQEwB0PH81IYD48bkEZuNgHe2eXUhuLLKCQRGmn8GUdiRaFPO', '2026-04-04 00:52:05', '2026-04-04 00:52:05', 1);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `blogs`
--
ALTER TABLE `blogs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `blogs_slug_unique` (`slug`);

--
-- Indexes for table `bookings`
--
ALTER TABLE `bookings`
  ADD PRIMARY KEY (`id`),
  ADD KEY `bookings_service_id_foreign` (`service_id`);

--
-- Indexes for table `cache`
--
ALTER TABLE `cache`
  ADD PRIMARY KEY (`key`),
  ADD KEY `cache_expiration_index` (`expiration`);

--
-- Indexes for table `cache_locks`
--
ALTER TABLE `cache_locks`
  ADD PRIMARY KEY (`key`),
  ADD KEY `cache_locks_expiration_index` (`expiration`);

--
-- Indexes for table `cars`
--
ALTER TABLE `cars`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `cars_car_slug_unique` (`car_slug`);

--
-- Indexes for table `car_bookings`
--
ALTER TABLE `car_bookings`
  ADD PRIMARY KEY (`id`),
  ADD KEY `car_bookings_car_id_foreign` (`car_id`);

--
-- Indexes for table `chatbot_leads`
--
ALTER TABLE `chatbot_leads`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `contact_messages`
--
ALTER TABLE `contact_messages`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indexes for table `galleries`
--
ALTER TABLE `galleries`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `inquiries`
--
ALTER TABLE `inquiries`
  ADD PRIMARY KEY (`id`),
  ADD KEY `inquiries_service_id_foreign` (`service_id`);

--
-- Indexes for table `jobs`
--
ALTER TABLE `jobs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `jobs_queue_index` (`queue`);

--
-- Indexes for table `job_batches`
--
ALTER TABLE `job_batches`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indexes for table `services`
--
ALTER TABLE `services`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `services_slug_unique` (`slug`);

--
-- Indexes for table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `blogs`
--
ALTER TABLE `blogs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `bookings`
--
ALTER TABLE `bookings`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `cars`
--
ALTER TABLE `cars`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `car_bookings`
--
ALTER TABLE `car_bookings`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `chatbot_leads`
--
ALTER TABLE `chatbot_leads`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `contact_messages`
--
ALTER TABLE `contact_messages`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `galleries`
--
ALTER TABLE `galleries`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT for table `inquiries`
--
ALTER TABLE `inquiries`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `services`
--
ALTER TABLE `services`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `bookings`
--
ALTER TABLE `bookings`
  ADD CONSTRAINT `bookings_service_id_foreign` FOREIGN KEY (`service_id`) REFERENCES `services` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `car_bookings`
--
ALTER TABLE `car_bookings`
  ADD CONSTRAINT `car_bookings_car_id_foreign` FOREIGN KEY (`car_id`) REFERENCES `cars` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `inquiries`
--
ALTER TABLE `inquiries`
  ADD CONSTRAINT `inquiries_service_id_foreign` FOREIGN KEY (`service_id`) REFERENCES `services` (`id`) ON DELETE SET NULL;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
