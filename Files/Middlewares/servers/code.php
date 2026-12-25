<?php
require __DIR__ . '/vendor/autoload.php';

use D3strukt0r\Votifier\Client\Exception\NotVotifierException;
use D3strukt0r\Votifier\Client\Exception\NuVotifierChallengeInvalidException;
use D3strukt0r\Votifier\Client\Exception\NuVotifierException;
use D3strukt0r\Votifier\Client\Exception\NuVotifierSignatureInvalidException;
use D3strukt0r\Votifier\Client\Exception\NuVotifierUnknownServiceException;
use D3strukt0r\Votifier\Client\Exception\NuVotifierUsernameTooLongException;
use D3strukt0r\Votifier\Client\Exception\Socket\NoConnectionException;
use D3strukt0r\Votifier\Client\Exception\Socket\PackageNotReceivedException;
use D3strukt0r\Votifier\Client\Exception\Socket\PackageNotSentException;
use D3strukt0r\Votifier\Client\Server\NuVotifier;
use D3strukt0r\Votifier\Client\Server\Votifier;
use D3strukt0r\Votifier\Client\Socket;
use D3strukt0r\Votifier\Client\Vote\VoteInterface;
use D3strukt0r\Votifier\Client\Server\ServerInterface;
use D3strukt0r\Votifier\Client\Vote\ClassicVote;

define("__ROOT__", $_SERVER["DOCUMENT_ROOT"]);
require_once(__ROOT__ . "/Files/Controllers/ControllersAll.php");
$settings = $db->query("SELECT * FROM settings");
$getSettings = $settings->fetch();
$tokenCheck = $getSettings["api_key"];
if (isset($_GET["token"]) && ($_GET["token"] == $tokenCheck)) {
    if (isset($_GET["voteInsert"]) && isset($_GET["id"]) && isset($_GET["name"])) {
        $serverController = $db->prepare("SELECT * FROM introductions WHERE id = ?");
        $serverController->execute(array($_GET["id"]));
        $getServerController = $serverController->fetch();
        $countdownServerVote = $db->prepare("SELECT S.*, V.* FROM introductions S INNER JOIN votes V ON V.serverID = S.id WHERE S.id = ? AND V.mcNick = ? AND V.lastDate > ?");
        $countdownServerVote->execute(array($_GET["id"], $_GET["name"], date("Y-m-d H:i:s")));
        if ($countdownServerVote->rowCount() < 1) {
            if ($getServerController["votifierType"] == 1) {
                $server = (new Votifier())
                    ->setHost($getServerController["votifierIP"])
                    ->setPort($getServerController["votifierPort"])
                    ->setPublicKey($getServerController["votifierPublic"]);
                $vote = (new ClassicVote())
                    ->setUsername($_GET["name"])
                    ->setServiceName('VOTIFIER CHALLANGE')
                    ->setAddress(getIP());
                try {
                    $server->sendVote($vote);
                    die("SUCCESS");
                } catch (InvalidArgumentException $e) {
                    die("UNSUCCESS");
                } catch (NoConnectionException $e) {
                    die("UNSUCCESS");
                } catch (PackageNotReceivedException $e) {
                    die("UNSUCCESS");
                } catch (PackageNotSentException $e) {
                    die("UNSUCCESS");
                }
            } else if ($getServerController["votifierType"] == 2) {
                $server = (new NuVotifier())
                    ->setHost($getServerController["votifierIP"])
                    ->setPort($getServerController["votifierPort"])
                    ->setPublicKey($getServerController["votifierPublic"]);
                $vote = (new ClassicVote())
                    ->setUsername($_GET["name"])
                    ->setServiceName('NUVOTIFIER CHALLANGE')
                    ->setAddress(getIP());
                try {
                    $server->sendVote($vote);
                    die("SUCCESS");
                } catch (InvalidArgumentException $e) {
                    die("UNSUCCESS");
                } catch (NoConnectionException $e) {
                    die("UNSUCCESS");
                } catch (PackageNotReceivedException $e) {
                    die("UNSUCCESS");
                } catch (PackageNotSentException $e) {
                    die("UNSUCCESS");
                } catch (NotVotifierException $e) {
                    die("UNSUCCESS");
                } catch (NuVotifierChallengeInvalidException $e) {
                    die("UNSUCCESS");
                } catch (NuVotifierSignatureInvalidException $e) {
                    die("UNSUCCESS");
                } catch (NuVotifierUnknownServiceException $e) {
                    die("UNSUCCESS");
                } catch (NuVotifierUsernameTooLongException $e) {
                    die("UNSUCCESS");
                } catch (NuVotifierException $e) {
                    die("UNSUCCESS");
                }
            } else if ($getServerController["votifierType"] == 3) {
            } else {
                die("SERVER_ERROR");
            }
        } else {
            die("VOTE_COUNTDOWN");
        }
    } else if (isset($_GET["voteCheck"])) {
        if ((post("type") != null) && (post("ip") != null) && (post("port") != null) && (post("key") != null)) {
            if (post("type") == 1) {
                $server = (new Votifier())
                    ->setHost(post("ip"))
                    ->setPort(post("port"))
                    ->setPublicKey(post("key"));
                try {
                    $server->verifyConnection();
                    die("SUCCESS");
                } catch (InvalidArgumentException $e) {
                    die("UNSUCCESS");
                } catch (NoConnectionException $e) {
                    die("UNSUCCESS");
                } catch (PackageNotReceivedException $e) {
                    die("UNSUCCESS");
                } catch (PackageNotSentException $e) {
                    die("UNSUCCESS");
                }
            } else if (post("type") == 2) {
                $server = (new NuVotifier())
                    ->setHost(post("ip"))
                    ->setPort(post("port"))
                    ->setPublicKey(post("key"));
                try {
                    $server->verifyConnection();
                    die("SUCCESS");
                } catch (InvalidArgumentException $e) {
                    die("UNSUCCESS");
                } catch (NoConnectionException $e) {
                    die("UNSUCCESS");
                } catch (PackageNotReceivedException $e) {
                    die("UNSUCCESS");
                } catch (PackageNotSentException $e) {
                    die("UNSUCCESS");
                } catch (NotVotifierException $e) {
                    die("UNSUCCESS");
                } catch (NuVotifierChallengeInvalidException $e) {
                    die("UNSUCCESS");
                } catch (NuVotifierSignatureInvalidException $e) {
                    die("UNSUCCESS");
                } catch (NuVotifierUnknownServiceException $e) {
                    die("UNSUCCESS");
                } catch (NuVotifierException $e) {
                    die("UNSUCCESS");
                }
            } else if (post("type") == 3) {
            } else {
                die("SERVER_ERROR");
            }
        } else {
            die("SERVER_ERROR");
        }
    } else {
        die("SERVER_ERROR");
    }
} else {
    die("TOKEN_ERROR");
}
