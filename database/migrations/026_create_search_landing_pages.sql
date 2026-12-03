CREATE TABLE `search_landing_pages` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `slug` varchar(255) NOT NULL,
  `query_text` varchar(255) NOT NULL,
  `title` varchar(255) NOT NULL,
  `meta_description` varchar(255) NOT NULL,
  `is_promoted` tinyint(1) NOT NULL DEFAULT 0,
  `promoted_at` datetime DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_slug` (`slug`),
  KEY `idx_query_text` (`query_text`),
  KEY `idx_promoted` (`is_promoted`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
