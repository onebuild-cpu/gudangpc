ALTER TABLE `vendors`
  ADD `priority_rank` INT NOT NULL DEFAULT 0 AFTER `store_rating`;

ALTER TABLE `vendors`
  ADD KEY `priority_rank` (`priority_rank`);
