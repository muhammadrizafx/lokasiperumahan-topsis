/*
Navicat MySQL Data Transfer

Source Server         : mysql
Source Server Version : 50624
Source Host           : 127.0.0.1:3306
Source Database       : db_perumahan

Target Server Type    : MYSQL
Target Server Version : 50624
File Encoding         : 65001

Date: 2019-02-12 02:06:12
*/

SET FOREIGN_KEY_CHECKS=0;

-- ----------------------------
-- Table structure for tbl_alternatif
-- ----------------------------
DROP TABLE IF EXISTS `tbl_alternatif`;
CREATE TABLE `tbl_alternatif` (
  `no_id` varchar(255) NOT NULL,
  `nama` varchar(255) DEFAULT NULL,
  `k1` varchar(255) DEFAULT NULL,
  `k2` varchar(255) DEFAULT NULL,
  `k3` varchar(255) DEFAULT NULL,
  `k4` varchar(255) DEFAULT NULL,
  `k5` varchar(255) DEFAULT NULL,
  `k6` varchar(255) DEFAULT NULL,
  `k7` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- ----------------------------
-- Records of tbl_alternatif
-- ----------------------------
INSERT INTO `tbl_alternatif` VALUES ('1', 'Sei Mencirim', '4', '3', '5', '2', '2', '3', '4');
INSERT INTO `tbl_alternatif` VALUES ('2', 'Medan Sunggal', '3', '2', '5', '2', '3', '3', '4');
INSERT INTO `tbl_alternatif` VALUES ('3', 'Marendal', '4', '2', '5', '2', '2', '3', '4');

-- ----------------------------
-- Table structure for tbl_ranktopsis
-- ----------------------------
DROP TABLE IF EXISTS `tbl_ranktopsis`;
CREATE TABLE `tbl_ranktopsis` (
  `kode` varchar(255) DEFAULT NULL,
  `nama` varchar(255) DEFAULT NULL,
  `nilai` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- ----------------------------
-- Records of tbl_ranktopsis
-- ----------------------------
INSERT INTO `tbl_ranktopsis` VALUES ('1', 'Sei Mencirim', '0.7484');
INSERT INTO `tbl_ranktopsis` VALUES ('2', 'Medan Sunggal', '0.2516');
INSERT INTO `tbl_ranktopsis` VALUES ('3', 'Marendal', '0.3741');

-- ----------------------------
-- Table structure for tbl_topsis
-- ----------------------------
DROP TABLE IF EXISTS `tbl_topsis`;
CREATE TABLE `tbl_topsis` (
  `kode` varchar(255) DEFAULT NULL,
  `nama` varchar(255) DEFAULT NULL,
  `k1` varchar(255) DEFAULT NULL,
  `k2` varchar(255) DEFAULT NULL,
  `k3` varchar(255) DEFAULT NULL,
  `k4` varchar(255) DEFAULT NULL,
  `k5` varchar(255) DEFAULT NULL,
  `k6` varchar(255) DEFAULT NULL,
  `k7` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- ----------------------------
-- Records of tbl_topsis
-- ----------------------------

-- ----------------------------
-- Table structure for tbl_user
-- ----------------------------
DROP TABLE IF EXISTS `tbl_user`;
CREATE TABLE `tbl_user` (
  `username` varchar(255) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `kategori` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- ----------------------------
-- Records of tbl_user
-- ----------------------------
INSERT INTO `tbl_user` VALUES ('admin', 'admin', 'admin');
INSERT INTO `tbl_user` VALUES ('user', 'user', 'user');
INSERT INTO `tbl_user` VALUES ('wahyu', '0157', 'user');
SET FOREIGN_KEY_CHECKS=1;
