<?php

$discordServerCheckerMinenix = $db->prepare("SELECT * FROM discordlogged WHERE userID = ? AND serverID = ?");
$discordServerCheckerMinenix->execute(array($getAccount["discord_id"], $getGiveawayServers['discord_id']));
$getDiscordServerCheckerMinenix = $discordServerCheckerMinenix->fetch(PDO::FETCH_ASSOC) ?: [];
