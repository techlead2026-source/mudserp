-- phpMyAdmin SQL Dump
-- version 3.3.9
-- http://www.phpmyadmin.net
--
-- Host: localhost
-- Generation Time: Feb 22, 2016 at 09:45 AM
-- Server version: 5.5.8
-- PHP Version: 5.3.5

SET SQL_MODE="NO_AUTO_VALUE_ON_ZERO";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8 */;

--
-- Database: `hypatias_chat`
--

-- --------------------------------------------------------

--
-- Table structure for table `chat`
--

CREATE TABLE IF NOT EXISTS `chat` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `date` varchar(16) NOT NULL,
  `from` int(11) NOT NULL,
  `to` int(11) NOT NULL,
  `msg` varchar(400) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=3 ;

--
-- Dumping data for table `chat`
--

INSERT INTO `chat` (`id`, `date`, `from`, `to`, `msg`) VALUES
(1, '20-04-15', 166, 165, 'hi'),
(2, '20-04-15', 166, 165, 'hjdkhas');

-- --------------------------------------------------------

--
-- Table structure for table `loginwa`
--

CREATE TABLE IF NOT EXISTS `loginwa` (
  `rollno` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(30) NOT NULL,
  `password` varchar(20) NOT NULL,
  PRIMARY KEY (`rollno`)
) ENGINE=InnoDB  DEFAULT CHARSET=latin1 AUTO_INCREMENT=167 ;

--
-- Dumping data for table `loginwa`
--

INSERT INTO `loginwa` (`rollno`, `name`, `password`) VALUES
(165, 'Indrajeet Gupta', 'ik'),
(166, 'Pankaj Kumar', 'pk');

-- --------------------------------------------------------

--
-- Table structure for table `onlineusers`
--

CREATE TABLE IF NOT EXISTS `onlineusers` (
  `RollNo` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  PRIMARY KEY (`RollNo`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `onlineusers`
--

INSERT INTO `onlineusers` (`RollNo`, `name`) VALUES
(165, 'Rahul'),
(166, 'Sachin');
