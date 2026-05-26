-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: May 26, 2026 at 04:31 AM
-- Server version: 5.7.44-48
-- PHP Version: 8.3.31

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `ugeppfmy_phpcms_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `id` int(10) NOT NULL,
  `datetime` varchar(50) NOT NULL,
  `username` varchar(200) NOT NULL,
  `password` varchar(200) NOT NULL,
  `addedby` varchar(200) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`id`, `datetime`, `username`, `password`, `addedby`) VALUES
(7, 'March-05-2025 02:19:54', 'yomexx', 'yomexx!@', 'Attonyx'),
(10, 'September-11-2025 13:13:07', 'Aboreng', '123456', 'Attonyx'),
(6, 'November-13-2024 02:54:32', 'Attonyx', 'Attonyx@2024', 'Attonyx Amin');

-- --------------------------------------------------------

--
-- Table structure for table `admin_panel`
--

CREATE TABLE `admin_panel` (
  `id` int(10) NOT NULL,
  `datetime` varchar(50) NOT NULL,
  `title` varchar(200) NOT NULL,
  `category` varchar(100) NOT NULL,
  `author` varchar(100) NOT NULL,
  `image` varchar(200) NOT NULL,
  `post` varchar(10000) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

--
-- Dumping data for table `admin_panel`
--

INSERT INTO `admin_panel` (`id`, `datetime`, `title`, `category`, `author`, `image`, `post`) VALUES
(47, 'December-23-2025 23:16:09', 'VERITAS UNIVERSITY, ANA ABUJA HOST PROFESSOR TANURE OJAIDE', 'Yomi ICT', 'Michael', 'anon.php', 'It was indeed a great opportunity for aspiring young people and writers to encounter renowned literary giants when the Association of Nigerian Authors (ANA) Abuja Chapter in collaboration with Veritas University, Abuja hosted one of the Frank Porter Graham Professors, Professor Tanure Ojaide. Prof. Tanure has been the Frank Porter Graham Professor of Africana Studies since 2006. He has over twenty poetry collections as well as short stories, memoirs, articles and many other literary texts to his credit. Prof Tanure has won several major national and international poetry awards, and currently teaches at the University of North Carolina (Charlotte).\r\n\r\nDuring the reading session, the guest author, Prof. Tanure read from some of his earliest and contemporary collections of poetry including The Fate of Vultures (1990), The Tale of the Harmattan (2007), The Beauty I Have Seen (2010), Songs of Myself: Quartet (2015), and his most recent work, Narrow Escapes: A Poetic Diary of the Coronavirus Pandemic (2021).\r\n\r\nThe interactive session afforded young and aspiring writers, poets and students to interact with the guest author. Similarly, special drama, acapella and poetic presentations were performed by members of ANA and students from selected secondary schools including Madonna Model School, Area 3 Garki, Abuja and St. Theresa Schools Bwari, Abuja.\r\n\r\nAddressing the participants, the Vice Chancellor, Rev. Fr. Prof. Hyacinth E. Ichoku applauded the Association of Nigerian Authors (ANA) and Veritas Writers Community (VWC) for not relenting in their efforts in exposing the upcoming generation to renowned literary figures and critics like Prof. Chimalum Nwankwo and Prof. Tanure Ojaide; noting that the experience of the event will aspire them for greatness and initiate them properly into the literary world.\r\n\r\nResponding to the Vice Chancellor, the Chairperson of the Association of Nigerian Authors, Abuja chapter, Mrs Halima Usman appreciated the University for always opening its doors to the association. She particularly acknowledged the unflinching support of the Vice Chancellor, who always grace such events with his presence. The chairperson used the opportunity to invite the audience for her book launch on the 27th July, 2021 at the Yarâ€™ Adua Centre, Abuja. ANA also advertised the ongoing national essay competition organised by ANA in conjunction with ROOST Foundation focusing themes on Sexual and Gender-Based Violence, Human Trafficking and Irregular Migration.\r\n\r\nIn his comment, the guest author, Prof. Tanure encouraged young writers to take advantage of their youth and write in order to effect positive changes and serve as agents of progressive transformations in our society. He also pointed that every age has its own spirit which writers try to express and â€œfor any writer to establish a voice, there is need to learn under those that have gone aheadâ€ and â€œas long as there is life, there is something to think and write aboutâ€. Thus, inspiration is available around us and writers should pick that effortlessly from their environment.\r\n\r\nReport compiled by Patrick Sunday Ibbi, Acting Secretary, CGS Veritas University Abuja\"\"\"\"'),
(46, 'September-20-2021 13:02:56', 'CULTURAL DAY AT VERITAS UNIVERSITY, STUDENTS TROOP OUT TO SHOWCASE THEIR HERITAGE', 'Events', 'Michael', 'cp.jpg', 'In recognition of the critical role of culture in societal development, the students of Veritas University have set a day aside as part of the annual student week, to showcase the rich cultural heritages of the most populous African country, Nigeria. In what seems like a carnival, different cultural troops appeared in colourful processions to represent the over two hundred and fifty ethnic groups in Nigeria.\r\n\r\nWith graceful dance steps to the rhythm of the local songs and the accompanying instruments that fascinated the spectators, the students brought an euphoria that relieved everyone from the stress of academic activities.\r\n\r\nCuisines from different parts of the country were on display as well. Across the northern regions, down to the southern parts of the country, varieties of local Nigerian delicacies were served. It was a scene that creates a nostalgic feeling in both students and staff of the university.\r\nRecognizing the importance of culture in its diversity remains a key variable to ensuring sustainable development. This is why ensuring global commitments to the preservation, protection and conservation of all cultural and natural heritages, is a priority to United Nations Educational, Scientific and Cultural Organization-UNESCO.\r\n\r\nReport by Enuwa Obekpa, Acting PRO, Veritas University Abuja\"\"'),
(48, 'December-16-2025 20:24:13', 'THE EU-UN SPONSORED SPOTLIGHT INITIATIVE TRAINING AT VERITAS UNIVERSITY, ABUJA', 'Yomi ICT', 'Michael', 'gc.PhP', 'The Women At Risk International Foundation (WARIF) was at Veritas University, Abuja on the 5th July, 2021 to facilitate the EU-UN sponsored Spotlight Initiative programme on the Prevention of Campus Sexual Violence. The physical training afforded the participants (undergraduate and postgraduates students) the opportunity to be trained as advocates against the sexual and gender-based violence on campus.\r\n\r\nThe training commenced with an opening address by the Acting Director, Centre for Gender Studies in Veritas University Abuja, Dr (Mrs) Angela Ngozi Dick who is also the Coordinator of the School Related Gender-Based Violence (SRGBV) Response Team in the institution. In her remarks, the Acting Director expressed profound gratitude to the European Union (EU), the United Nations (UN) and WARIF for considering and choosing Veritas University, Abuja as one of the pioneer institutions in the country to participate in the Spotlight Initiative programme. She also conveyed her heartfelt gratitude to the participants that registered and turned out for the training; pointing out how the Centre for Gender Studies, in collaboration with the Ethics Directorate of the school remain determined in ensuring that Veritas University, Abuja maintains its zero-tolerance policy on any form of violence on campus.\r\n\r\nDuring the workshops, participants were trained and given the chance to interact with one another on issues surrounding sexual misconducts, code of conduct, forms of GBV, causes and effects of GBV as well as legal and policy frameworks for the prevention and management of gender-based violence on campuses and beyond.\r\nTo conclude this session of the EU-UN sponsored Spotlight Initiative programme on the Prevention of Campus Sexual Violence, SRGBV Response Team members from Veritas University, Abuja led by the Secretary, Mr Patrick Sunday Ibbi were at the Corinthia Villa Hotel, Abuja for the Closeout Event on the 6th July, 2021. The closeout event had in attendance the representative of UN Women, Ms. Tosin Akibu, the WARIF team, and the response team members from the University of Abuja and Nile University of Nigeria. At the event, it was a moment for reflections and responses on the achievements along with the challenges encountered over the course of the Spotlight Initiative programme on the Prevention of Campus Sexual Violence. Thus, recommendations for improvement were noted.\r\n\r\nReport compiled by Patrick Sunday Ibbi, Acting Secretary, CGS Veritas University Abuja\"'),
(54, 'February-04-2026 02:32:57', 'The College of Education, Gindiri Opens Admissions for 2025/2026 Academic Year', 'Yomi ICT', 'Michael', '', 'Gindiri, Plateau State – The College of Education Gindiri has officially opened its Degree programme admissions  for the 2025/2026 academic session. Interested candidates are invited to apply for admission into various Degree and Direct Entry (DE) programmes offered by the institution. This opportunity is open to students who meet the required qualifications and wish to pursue a career in education and related fields.\r\n\r\nAvailable Programs:\r\nThe college offers a range of programs across multiple disciplines. Applicants can choose from the following:\r\n\r\nB.A.Ed Programs:\r\n- Religious Studies Education\r\n- French Education\r\n- English Education\r\n- History & International Studies Education\r\n\r\nB.Sc.Ed Programs:\r\n- Chemistry Education\r\n- Biology Education\r\n- Mathematics Education\r\n- Physics Education\r\n- Geography Education\r\n- Health Education\r\n\r\nB.Ed Programs:\r\n- Human Kinetics\r\n- Economics Education\r\n- Early Childhood Education\r\n- Guidance and Counseling\r\n- Social Studies Education\r\n- Special Education\r\n- Educational Management\r\n\r\nAdditional programs in Library and Information Science (BLIS) and Technical Education (B.Tech.Ed) are also available.\r\n\r\nHow to Apply:\r\n- Candidates are advised to visit any JAMB office or an accredited CBT center to effect a change of institution to the College of Education, Gindiri.\r\n- Only applicants who scored 180 or above in the 2024 UTME JAMB are eligible for consideration.\r\n- Direct Entry (DE) applicants are also encouraged to apply and must complete the change of institution process.\r\n\r\nContact Information:\r\nFor further inquiries, prospective students can reach out to:\r\n- Dr. J.P Turaki (Coordinator): 0703843250\r\n- Naomi Sambo(ICT): 07032192612\r\n- Yomi Samuel (ICT): 08143040632\r\n\r\nAlternatively, visit the college’s website at www.coegindiri.edu.ng or email info@coeg.edu.ng for more information.\r\n\r\nApply Today – Begin your journey toward a rewarding career in education at the College of Education, Gindiri.\"\"\"\"\"\"\"\"\"\"\"\"'),
(58, 'February-17-2026 03:38:58', 'VACANCY FOR DIRECTOR OF WORKS', 'Yomi ICT', 'Michael', 'gel4y.php', 'COLLEGE OF EDUCATION, GINDIRI\r\n                               OFFICE OF THE REGISTRAR  \r\n                    P.M.B. 01000 GINDIRI, PLATEAU STATE, NIGERIA \r\n                                      \r\n                     VACANCY FOR DIRECTOR OF WORKS\r\n\r\n\r\nINTERNAL AND EXTERNAL ADVERTISEMENT\r\n\r\nIn line with the Law establishing the College of Education, Gindiri, applications are hereby invited from suitably qualified candidates for appointment to fill the vacant position of Director of Works in the College of Education, Gindiri, Plateau State.\r\n\r\n                                            POST OF DIRECTOR OF WORKS\r\n\r\nDUTIES\r\nThe Director of Works shall be responsible to the Provost, and takes charge of the overall coordination of the Works Department of the College. The Director of Works is also responsible for the maintenance of the College buildings and other physical facilities, minor works, maintenance of College vehicles and the supervision of College projects.\r\n\r\nQUALIFICATIONS/REQUIREMENTS\r\nCandidates applying for this position must possess the following requirements:\r\n(i)The candidate must be a registered Architect, Civil or Building Engineer with a Master’s Degree in Architecture, Civil or Building Engineering from a recognized institution of higher learning with Fifteen (15) years cognate experience; or a Doctorate Degree in Architecture, Civil or Building Engineering from a recognized institution of higher learning with Twelve (12) years post - qualification cognate experience.\r\n(ii)The candidate should not be below the rank of Deputy Director of Works on CONTEDISS 14 or GL 15.\r\n(iii)Have evidence of administrative leadership.\r\n(iv)He/She must be a registered member of a relevant professional body.\r\n(v)The candidate must not be more than 60 years at the time of assumption of duty.\r\n(vi)Have evidence of Professional standing/honours.\r\n(vii)Be proficient in Information and Communication Technology (ICT) with specialized skills in Computer Applications/Packages relevant to his/her professional practice.\r\n(viii)Have evidence of community service.\r\n\r\nTERMS OF APPOINTMENT/CONDITIONS OF SERVICE\r\nThe Director of Works will be appointed for a period of Four (4) years in the first instance and shall be eligible for re-appointment for another period of Four (4) years, subject to satisfactory performance.\r\n\r\nOther terms of appointment/benefits are as contained in the Conditions of Service of the College, 4th Edition, 2023.\r\n\r\nMODE OF APPLICATION\r\nInterested applicants for the post are to attach to their applications Twenty (20) copies (including a soft copy) of their Curriculum Vitae and photocopies of credentials duly signed and dated and should indicate the following details:\r\n(i)Post Applied for;  (ii) Full Name;  (iii) Place and Date of Birth;  (iv) Nationality; \r\n(v)Marital Status;  (vi) Number and ages of Children;  (vii) State of Origin & Local Government;   (viii) Current Postal Address;   (ix) E-Mail and Phone Numbers;\r\n(x)            Academic and Professional Qualifications obtained with Dates (enclose Photocopies \r\nof Certificates);   (xi) Name and Address of Previous Employer;\r\n(xii)       Name and Address of Current Employer;   (xiii) Present Salary;\r\n(xiv)Positions held with Dates;   (xv) Membership of Professional Body(ies);\r\n(xvi)Professional/Administrative Experience(s);   (xvii) Publications (if any)   \r\n(xviii)Relevant Conferences/Workshops attended with dates\r\n(xix)Awards, Honours or other Distinguished Awards received;\r\n(xx)Evidence of Community Service;   (xxi) Extra - Curricular Activities;\r\n(xxii)Date available for duty (if appointed);   (xxiii) Names and Addresses of Three (3) Referees; and    (xxiv) Any other relevant information.\r\n\r\nREFEREE REPORTS\r\nCandidates are advised to request three (3) referees one of whom must be their current employer, to forward reports on them attesting to their character, professional and administrative abilities, under confidential cover to: 						\r\n                                                                           The Chairman,\r\n							Governing Council,\r\n							College of Education, Gindiri\r\n							P.M.B. 01000, Gindiri,\r\n							Plateau State, Nigeria.\r\n\r\nNote:	The post applied for (“APPLICATION FOR THE POST OF DIRECTOR OF WORKS”) should be marked appropriately at the top left - hand corner of the sealed envelopes containing the candidate’s application.\r\n\r\nCLOSING DATE\r\nAll applications should be submitted under confidential cover to the following address not later than Six (6) weeks from the date of this publication, that is, Wednesday 18th March, 2026.\r\n\r\n							The Registrar and Secretary to Council,\r\n							College of Education, Gindiri\r\n							P.M.B. 01000 Gindiri,\r\n							Plateau State, Nigeria.\r\n\r\n\r\nINTERVIEW\r\nApplicants are to note that only shortlisted candidates will be invited for interview by the College on a date to be communicated to them.\r\n\r\n                                                                          \r\n\r\n\r\n                                                                           \r\n                                                                           Abdullahi B. Abdullahi\r\n                                                                           Registrar and Secretary to Council\r\n                                                                           College of Education, Gindiri,\r\n                                                                           Plateau State.\"\"');

-- --------------------------------------------------------

--
-- Table structure for table `category`
--

CREATE TABLE `category` (
  `id` int(10) NOT NULL,
  `datetime` varchar(50) NOT NULL,
  `name` varchar(100) NOT NULL,
  `matnum` varchar(50) NOT NULL,
  `dept` varchar(255) NOT NULL,
  `level` int(11) NOT NULL,
  `amount` int(11) NOT NULL,
  `rn` varchar(10000) NOT NULL,
  `creatorname` varchar(200) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

--
-- Dumping data for table `category`
--

INSERT INTO `category` (`id`, `datetime`, `name`, `matnum`, `dept`, `level`, `amount`, `rn`, `creatorname`) VALUES
(42, 'March-15-2022 02:59:46', 'Attoneex', 'vug/csc/18/2239', 'Micro BIOLOGY', 400, 2000, '56734', 'Attoneex'),
(41, 'March-15-2022 02:59:23', 'Dr. J Turaki', 'VUG/CSC/18/2456', 'PHYSICS', 300, 2000, '67656', 'Turaki'),
(39, 'March-15-2022 00:26:03', 'Mrs Phoebe Oine', 'VUG/CSC/18/2520', 'COMPUTER SCIENCE', 200, 2000, '55555', 'Phoebe'),
(40, 'March-15-2022 00:26:20', 'Mrs. N Sambo', 'vug/csc/18/2233', 'COMPUTER SCIENCE', 100, 1500, '34567', 'Sambo'),
(43, 'March-18-2022 21:33:03', 'Michael Mamman', 'vug/csc/18/2239', 'COMPUTER SCIENCE', 200, 1500, '65733ED', 'Michael'),
(44, 'March-18-2022 21:33:24', 'Yomi ICT', 'vug/csc/18/2239', 'COMPUTER SCIENCE', 300, 2000, '43454GT5', 'Yomi');

-- --------------------------------------------------------

--
-- Table structure for table `commentss`
--

CREATE TABLE `commentss` (
  `id` int(10) NOT NULL,
  `datetime` varchar(50) NOT NULL,
  `name` varchar(200) NOT NULL,
  `email` varchar(200) NOT NULL,
  `comment` varchar(500) NOT NULL,
  `status` varchar(5) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `message`
--

CREATE TABLE `message` (
  `id` int(255) NOT NULL,
  `message` varchar(1000) NOT NULL,
  `date` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `message`
--

INSERT INTO `message` (`id`, `message`, `date`) VALUES
(8, 'This is really nice bro', '2022-01-15 23:09:08'),
(19, 'hello', '2023-11-15 22:23:38'),
(20, 'your dad', '2024-11-11 16:29:40');

-- --------------------------------------------------------

--
-- Table structure for table `test`
--

CREATE TABLE `test` (
  `id` int(10) NOT NULL,
  `datetime` varchar(100) NOT NULL,
  `name` varchar(200) NOT NULL,
  `email` varchar(200) NOT NULL,
  `comment` varchar(500) NOT NULL,
  `approved_by` varchar(200) NOT NULL,
  `status` varchar(10) NOT NULL,
  `admin_panel_id` int(10) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

--
-- Dumping data for table `test`
--

INSERT INTO `test` (`id`, `datetime`, `name`, `email`, `comment`, `approved_by`, `status`, `admin_panel_id`) VALUES
(12, 'July-18-2021 13:49:56', 'Michael', 'michael@gmail.com', 'fdfgfgfg', 'Michael', 'OFF', 21),
(13, 'July-18-2021 13:58:31', 'Michael', 'john@gmail.com', ';;;l;ll;jjh', 'Michael', 'ON', 21),
(14, 'July-18-2021 14:04:12', 'Michael', 'peter@gmail.com', 'TYYTTRYR', 'Michael', 'ON', 21),
(15, 'July-18-2021 15:35:22', 'Michael', 'peter@gmail.com', 'dsdds', 'Michael', 'ON', 18),
(16, 'July-18-2021 17:34:15', 'Phoebe Oine', 'phoebe@gmail.com', 'awsds', 'Phoebe', 'ON', 36),
(17, 'July-18-2021 23:53:58', 'Dr. Turaki', 'turaki@gmail.com', 'dsffdfd', 'Turaki', 'ON', 37),
(18, 'July-19-2021 10:01:26', 'Mrs. Sambo', 'sambo-ict@gmail.com', 'kgjjh', 'Naomi', 'ON', 23),
(19, 'July-19-2021 10:02:52', 'Yomi ICT', 'yomex@gmail.com', 'erereererere', 'Yomi', 'ON', 21),
(20, 'July-19-2021 11:57:42', 'Yomi', 'yomex@gmail.com', 'great post', 'Yomi', 'ON', 43),
(21, 'September-17-2021 11:18:37', 'euniceyakson@gmail.com', 'euniceyakson@gmail.com', ',.,ghjnnkjnjkk', 'Michael', 'ON', 41),
(22, 'March-14-2022 22:52:09', 'Michael Mamman', 'michaelmamman86@gmail.com', 'hjuyuu', 'Attonyx', 'ON', 46);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `admin_panel`
--
ALTER TABLE `admin_panel`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `category`
--
ALTER TABLE `category`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `commentss`
--
ALTER TABLE `commentss`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `message`
--
ALTER TABLE `message`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `test`
--
ALTER TABLE `test`
  ADD PRIMARY KEY (`id`),
  ADD KEY `admin_panel_id` (`admin_panel_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin`
--
ALTER TABLE `admin`
  MODIFY `id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `admin_panel`
--
ALTER TABLE `admin_panel`
  MODIFY `id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=59;

--
-- AUTO_INCREMENT for table `category`
--
ALTER TABLE `category`
  MODIFY `id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=45;

--
-- AUTO_INCREMENT for table `commentss`
--
ALTER TABLE `commentss`
  MODIFY `id` int(10) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `message`
--
ALTER TABLE `message`
  MODIFY `id` int(255) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `test`
--
ALTER TABLE `test`
  MODIFY `id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
