<?php

include_once dirname(__DIR__, 1) . "/libs/ajax.php";

if (!session_id()) {
    session_name($config["cookieName"] . "_Session");
    session_start();
}

if($_SERVER['REQUEST_METHOD'] == 'POST')
{
	if (isset($_POST["postid"]) && is_numeric($_POST["postid"]))
	{
        $post = $db->query("SELECT p.content, p.deletedby, t.draft, t.startuser FROM posts p JOIN threads t ON t.threadid = p.thread WHERE p.postid='" . $db->real_escape_string($_POST["postid"]) . "'");
        while($row = $post->fetch_assoc())
	    {
            if ($row["draft"] == 1 && (!isset($_SESSION["userid"]) || $_SESSION["userid"] != $row["startuser"])) continue;
            if (!(get_role_permissions() & PERM_VIEW_THREAD)) continue;
            if (!isset($row["deletedby"]))
            {
                echo "[quote]";
                $quotecontent = preg_replace("/\[quote\](.+?)\[\/quote\]\s+/is", "", $row["content"]);
                $quotecontent = preg_replace("/\[blockquote\](.+?)\[\/blockquote\]\s+/is", "", $quotecontent);
                echo $quotecontent;
                echo "[/quote]";
                echo "\n";
            }
        }
    }
	if (isset($_POST["postRaw"]) && strlen($_POST["postRaw"]) <= $config['maxCharsPerPost'])
	{
        echo formatPost(htmlspecialchars_decode($_POST["postRaw"]));
    }
}
?>
