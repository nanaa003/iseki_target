-- ============================================================
-- Database: iseki_target
-- Sistem Target & Actual Produksi
-- ============================================================

CREATE DATABASE IF NOT EXISTS iseki_target
  CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;

USE iseki_target;

-- ------------------------------------------------------------
-- 1. type_users — role user (Admin, Leader)
-- ------------------------------------------------------------
CREATE TABLE type_users (
  Id_Type_User   INT(11) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  Nme_Type_User VARCHAR(11)  NOT NULL,
  created_at     TIMESTAMP NULL DEFAULT NULL,
  updated_at     TIMESTAMP NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- ------------------------------------------------------------
-- 2. divisions — divisi
-- ------------------------------------------------------------
CREATE TABLE divisions (
  Id_Division   INT(11) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  Name_Division VARCHAR(55)  NOT NULL,
  created_at    TIMESTAMP NULL DEFAULT NULL,
  updated_at    TIMESTAMP NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- ------------------------------------------------------------
-- 3. teams — tim kerja, FK ke divisions
-- ------------------------------------------------------------
CREATE TABLE teams (
  Id_Team     INT(11) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  Name_Team   VARCHAR(55)  NOT NULL,
  Id_Division INT(11) UNSIGNED NOT NULL,
  created_at  TIMESTAMP NULL DEFAULT NULL,
  updated_at  TIMESTAMP NULL DEFAULT NULL,

  FOREIGN KEY (Id_Division) REFERENCES divisions(Id_Division)
    ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- ------------------------------------------------------------
-- 4. categories — kategori (Safety, Cost, Quality, dll)
-- ------------------------------------------------------------
CREATE TABLE categories (
  Id_Category   INT(11) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  Name_Category VARCHAR(55)  NOT NULL,
  created_at    TIMESTAMP NULL DEFAULT NULL,
  updated_at    TIMESTAMP NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- ------------------------------------------------------------
-- 5. users — user login
-- ------------------------------------------------------------
CREATE TABLE users (
  Id_User        INT(11) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  Name_User      VARCHAR(55)  NOT NULL,
  Username_User  VARCHAR(55)  NOT NULL,
  Password_User  VARCHAR(55)  NOT NULL,
  Id_Type_User   INT(11) UNSIGNED NULL,
  Id_Team        INT(11) UNSIGNED NULL,
  created_at     TIMESTAMP NULL DEFAULT NULL,
  updated_at     TIMESTAMP NULL DEFAULT NULL,

  FOREIGN KEY (Id_Type_User) REFERENCES type_users(Id_Type_User)
    ON DELETE SET NULL ON UPDATE CASCADE,
  FOREIGN KEY (Id_Team)      REFERENCES teams(Id_Team)
    ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- ------------------------------------------------------------
-- 6. score_target — KPI target & actual per team per kategori per bulan
-- ------------------------------------------------------------
CREATE TABLE score_target (
  Id_Score_Target INT(11) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  Target_Value    DECIMAL(10,2) NOT NULL,
  Actual_Value    DECIMAL(10,2) NOT NULL,
  Id_Category     INT(11) UNSIGNED NOT NULL,
  Year            YEAR          NOT NULL,
  Month           TINYINT       NOT NULL COMMENT '1-12',
  Id_Team         INT(11) UNSIGNED NOT NULL,
  created_at      TIMESTAMP NULL DEFAULT NULL,
  updated_at      TIMESTAMP NULL DEFAULT NULL,

  FOREIGN KEY (Id_Category) REFERENCES categories(Id_Category)
    ON DELETE CASCADE ON UPDATE CASCADE,
  FOREIGN KEY (Id_Team)     REFERENCES teams(Id_Team)
    ON DELETE CASCADE ON UPDATE CASCADE,

  UNIQUE KEY score_target_unique (Id_Team, Id_Category, Year, Month)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- ------------------------------------------------------------
-- 7. score_improvements — Improvement target & actual per team per kategori per bulan
-- ------------------------------------------------------------
CREATE TABLE score_improvements (
  Id_Score_Improvement INT(11) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  Target_Value         DECIMAL(10,2) NOT NULL,
  Actual_Value         DECIMAL(10,2) NOT NULL,
  Id_Category          INT(11) UNSIGNED NOT NULL,
  Year                 YEAR          NOT NULL,
  Month                TINYINT       NOT NULL COMMENT '1-12',
  Id_Team              INT(11) UNSIGNED NOT NULL,
  created_at           TIMESTAMP NULL DEFAULT NULL,
  updated_at           TIMESTAMP NULL DEFAULT NULL,

  FOREIGN KEY (Id_Category) REFERENCES categories(Id_Category)
    ON DELETE CASCADE ON UPDATE CASCADE,
  FOREIGN KEY (Id_Team)     REFERENCES teams(Id_Team)
    ON DELETE CASCADE ON UPDATE CASCADE,

  UNIQUE KEY score_improvements_unique (Id_Team, Id_Category, Year, Month)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- ------------------------------------------------------------
-- 8. temuans — temuan + perbaikan (1 tabel, mengikuti pola iseki fisrol)
-- ------------------------------------------------------------
CREATE TABLE temuans (
  Id_Temuan               INT(11) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  Desc_Temuan             TEXT          NOT NULL,
  Path_Photo_Temuan_1     VARCHAR(255)  NULL,
  Path_Photo_Temuan_2     VARCHAR(255)  NULL,
  NIK_Penemu              VARCHAR(50)   NULL,
  Date_Temuan             DATE          NOT NULL,
  Status                  ENUM('open','closed') NOT NULL DEFAULT 'open',
  Desc_Improvement        TEXT          NULL,
  Path_Photo_Improvement_1 VARCHAR(255) NULL,
  Path_Photo_Improvement_2 VARCHAR(255) NULL,
  NIK_PIC_Proses          VARCHAR(50)   NULL,
  Date_Improvement        DATE          NULL,
  Id_Category             INT(11) UNSIGNED NOT NULL,
  Id_Team                 INT(11) UNSIGNED NOT NULL,
  created_at              TIMESTAMP NULL DEFAULT NULL,
  updated_at              TIMESTAMP NULL DEFAULT NULL,

  FOREIGN KEY (Id_Category) REFERENCES categories(Id_Category)
    ON DELETE CASCADE ON UPDATE CASCADE,
  FOREIGN KEY (Id_Team)     REFERENCES teams(Id_Team)
    ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
