-- phpMyAdmin SQL Dump
-- version 3.4.5
-- http://www.phpmyadmin.net
--
-- Host: localhost
-- Generation Time: Aug 19, 2024 at 01:16 PM
-- Server version: 5.5.16
-- PHP Version: 5.3.8

SET SQL_MODE="NO_AUTO_VALUE_ON_ZERO";
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8 */;

--
-- Database: `bloodd`
--

-- --------------------------------------------------------

--
-- Table structure for table `addmin`
--

CREATE TABLE IF NOT EXISTS `addmin` (
  `uid` varchar(20) DEFAULT NULL,
  `pw` varchar(15) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `addmin`
--

INSERT INTO `addmin` (`uid`, `pw`) VALUES
('addmin123', '123');

-- --------------------------------------------------------

--
-- Table structure for table `blood_donorreg`
--

CREATE TABLE IF NOT EXISTS `blood_donorreg` (
  `fname` varchar(20) DEFAULT NULL,
  `lname` varchar(20) DEFAULT NULL,
  `pno` int(12) DEFAULT NULL,
  `uid` varchar(15) NOT NULL,
  `pw` varchar(15) DEFAULT NULL,
  `bt` varchar(5) DEFAULT NULL,
  `age` varchar(20) DEFAULT NULL,
  `mh` varchar(200) DEFAULT NULL,
  PRIMARY KEY (`uid`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `blood_donorreg`
--

INSERT INTO `blood_donorreg` (`fname`, `lname`, `pno`, `uid`, `pw`, `bt`, `age`, `mh`) VALUES
('thejan', 'devinda', 144423, 'thejan5', '123', 'A+', '23', 'good');

-- --------------------------------------------------------

--
-- Table structure for table `blood_recipient`
--

CREATE TABLE IF NOT EXISTS `blood_recipient` (
  `fname` varchar(20) DEFAULT NULL,
  `lname` varchar(20) DEFAULT NULL,
  `pno` int(12) DEFAULT NULL,
  `uid` varchar(15) NOT NULL,
  `pw` varchar(15) DEFAULT NULL,
  `bt` varchar(5) DEFAULT NULL,
  `age` varchar(20) DEFAULT NULL,
  `mh` varchar(200) DEFAULT NULL,
  PRIMARY KEY (`uid`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `blood_recipient`
--

INSERT INTO `blood_recipient` (`fname`, `lname`, `pno`, `uid`, `pw`, `bt`, `age`, `mh`) VALUES
('dimuthu', 'dilshan', 758009355, 'dimuthu@gmail.c', '123', 'a+', '20', 'good'),
('ransi', 'ransi', 2147483647, 'ransi', '123', 'A+', '21', 'good');

-- --------------------------------------------------------

--
-- Table structure for table `brequest`
--

CREATE TABLE IF NOT EXISTS `brequest` (
  `uid` varchar(15) DEFAULT NULL,
  `bt` varchar(10) DEFAULT NULL,
  `mh` varchar(200) DEFAULT NULL,
  KEY `uid` (`uid`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `givenblood`
--

CREATE TABLE IF NOT EXISTS `givenblood` (
  `uid` varchar(10) DEFAULT NULL,
  `bt` varchar(10) DEFAULT NULL,
  `avai_datetime` varchar(100) DEFAULT NULL,
  `address` varchar(10) DEFAULT NULL,
  KEY `uid` (`uid`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `givenblood`
--

INSERT INTO `givenblood` (`uid`, `bt`, `avai_datetime`, `address`) VALUES
('thejan5', 'AB+', '2020 05 05', 'gelioya');

-- --------------------------------------------------------

--
-- Table structure for table `request`
--

CREATE TABLE IF NOT EXISTS `request` (
  `uid` varchar(15) DEFAULT NULL,
  `bt` varchar(10) DEFAULT NULL,
  `mh` varchar(200) DEFAULT NULL,
  KEY `uid` (`uid`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `request`
--

INSERT INTO `request` (`uid`, `bt`, `mh`) VALUES
('ransi', 'AB+', 'good'),
('ransi', 'AB+', 'good'),
('ransi', 'AB+', 'good'),
('ransi', 'AB+', 'good');

--
-- Constraints for dumped tables
--

--
-- Constraints for table `brequest`
--
ALTER TABLE `brequest`
  ADD CONSTRAINT `brequest_ibfk_1` FOREIGN KEY (`uid`) REFERENCES `blood_recipient` (`uid`);

--
-- Constraints for table `givenblood`
--
ALTER TABLE `givenblood`
  ADD CONSTRAINT `givenblood_ibfk_1` FOREIGN KEY (`uid`) REFERENCES `blood_donorreg` (`uid`);

--
-- Constraints for table `request`
--
ALTER TABLE `request`
  ADD CONSTRAINT `request_ibfk_1` FOREIGN KEY (`uid`) REFERENCES `blood_recipient` (`uid`);

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
