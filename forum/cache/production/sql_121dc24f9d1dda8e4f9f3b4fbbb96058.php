<?php exit; ?>
1742318266
SELECT m.*, u.user_colour, g.group_colour, g.group_type FROM (phpblun_moderator_cache m) LEFT JOIN phpblun_users u ON (m.user_id = u.user_id) LEFT JOIN phpblun_groups g ON (m.group_id = g.group_id) WHERE m.display_on_index = 1
6
a:0:{}