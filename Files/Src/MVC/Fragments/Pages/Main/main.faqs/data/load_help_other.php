<?php

$helpOther = $db->prepare("SELECT HA.title as grande, HA.id as siteID, HA.slug as sluging
                                                  FROM helpcenter HA
                                                  WHERE HA.id != ?
                                                  ORDER BY HA.id DESC
                                                  LIMIT 15");
$helpOther->execute([get("id")]);
