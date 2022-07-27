#
# Table structure for table 'tx_extbibsonomycsl_domain_model_citationstylesheet'
#
CREATE TABLE tx_extbibsonomycsl_domain_model_citationstylesheet
(

    uid              int(11) NOT NULL auto_increment,
    pid              int(11) DEFAULT '0' NOT NULL,

    id               varchar(255) DEFAULT '' NOT NULL,
    title            varchar(255) DEFAULT '' NOT NULL,
    xml_source       text                    NOT NULL,

    tstamp           int(11) unsigned DEFAULT '0' NOT NULL,
    crdate           int(11) unsigned DEFAULT '0' NOT NULL,
    cruser_id        int(11) unsigned DEFAULT '0' NOT NULL,
    deleted          tinyint(4) unsigned DEFAULT '0' NOT NULL,
    hidden           tinyint(4) unsigned DEFAULT '0' NOT NULL,
    starttime        int(11) unsigned DEFAULT '0' NOT NULL,
    endtime          int(11) unsigned DEFAULT '0' NOT NULL,

    t3ver_oid        int(11) DEFAULT '0' NOT NULL,
    t3ver_id         int(11) DEFAULT '0' NOT NULL,
    t3ver_wsid       int(11) DEFAULT '0' NOT NULL,
    t3ver_label      varchar(255) DEFAULT '' NOT NULL,
    t3ver_state      tinyint(4) DEFAULT '0' NOT NULL,
    t3ver_stage      int(11) DEFAULT '0' NOT NULL,
    t3ver_count      int(11) DEFAULT '0' NOT NULL,
    t3ver_tstamp     int(11) DEFAULT '0' NOT NULL,
    t3ver_move_id    int(11) DEFAULT '0' NOT NULL,

    t3_origuid       int(11) DEFAULT '0' NOT NULL,
    sys_language_uid int(11) DEFAULT '0' NOT NULL,
    l10n_parent      int(11) DEFAULT '0' NOT NULL,
    l10n_diffsource  mediumblob,

    PRIMARY KEY (uid),
    KEY              parent (pid),
    KEY              t3ver_oid (t3ver_oid,t3ver_wsid),
    KEY language (l10n_parent,sys_language_uid)

);

#
# Table structure for table 'tx_extbibsonomycsl_domain_model_authentication'
#
CREATE TABLE `tx_extbibsonomycsl_domain_model_authentication`
(
    `uid`                     int(11) NOT NULL AUTO_INCREMENT,
    `pid`                     int(11) NOT NULL DEFAULT '0',
    `host_address`            varchar(225) NOT NULL DEFAULT '',
    `host_user_name`          varchar(255) NOT NULL DEFAULT '',
    `host_api_key`            varchar(255)          DEFAULT '',
    `serialized_access_token` text,
    `enable_o_auth`           tinyint(3) unsigned NOT NULL,
    `create_date`             int(11) unsigned NOT NULL DEFAULT '0',
    `tstamp`                  int(11) unsigned NOT NULL DEFAULT '0',
    `crdate`                  int(11) unsigned NOT NULL DEFAULT '0',
    `cruser_id`               int(11) unsigned NOT NULL DEFAULT '0',
    `deleted`                 tinyint(4) unsigned NOT NULL DEFAULT '0',
    `hidden`                  tinyint(4) unsigned NOT NULL DEFAULT '0',
    `starttime`               int(11) unsigned NOT NULL DEFAULT '0',
    `endtime`                 int(11) unsigned NOT NULL DEFAULT '0',
    `t3ver_oid`               int(11) NOT NULL DEFAULT '0',
    `t3ver_id`                int(11) NOT NULL DEFAULT '0',
    `t3ver_wsid`              int(11) NOT NULL DEFAULT '0',
    `t3ver_label`             varchar(255) NOT NULL DEFAULT '',
    `t3ver_state`             tinyint(4) NOT NULL DEFAULT '0',
    `t3ver_stage`             int(11) NOT NULL DEFAULT '0',
    `t3ver_count`             int(11) NOT NULL DEFAULT '0',
    `t3ver_tstamp`            int(11) NOT NULL DEFAULT '0',
    `t3ver_move_id`           int(11) NOT NULL DEFAULT '0',
    `sys_language_uid`        int(11) NOT NULL DEFAULT '0',
    `l10n_parent`             int(11) NOT NULL DEFAULT '0',
    `l10n_diffsource`         mediumblob,
    PRIMARY KEY (`uid`),
    UNIQUE KEY `host_address` (`host_address`,`host_user_name`,`enable_o_auth`,`cruser_id`),
    KEY                       `parent` (`pid`),
    KEY                       `t3ver_oid` (`t3ver_oid`,`t3ver_wsid`),
    KEY                       `language` (`l10n_parent`,`sys_language_uid`)
)AUTO_INCREMENT=8;
