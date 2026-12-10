<?php

include_once dirname(__DIR__, 1) . "/libs/ajax.php";

if ($_SERVER['REQUEST_METHOD'] == 'POST')
{
    if (isset($_POST["postid"]) && is_numeric($_POST["postid"]))
    {
        $post = $db->query("SELECT content, deletedby, thread FROM posts WHERE postid='" . $db->real_escape_string($_POST["postid"]) . "'");
        if ($post->num_rows < 1) exit();
        $row = $post->fetch_assoc();
        $thread = $db->query("SELECT category, draft FROM threads WHERE threadid='" . $row["thread"] . "'");
        if ($thread->num_rows < 1) exit();
        $thread_row = $thread->fetch_assoc();
        $category = $db->query("SELECT * FROM categories WHERE categoryid='" . $thread_row["category"] . "'");
        if ($category->num_rows < 1) exit();
        $crow = $category->fetch_assoc();
        get_permission_from_category($crow);
        
        if (!(get_role_permissions() & PERM_VIEW_CATEGORY) || !(get_role_permissions() & PERM_VIEW_THREAD)) exit();        
        if (isset($row["deletedby"])) exit();
        if ($thread_row["draft"] == 1) exit();
        
        echo "[quote]";
        $quotecontent = preg_replace("/\[quote\](.+?)\[\/quote\]\s+/is", "", $row["content"]);
        $quotecontent = preg_replace("/\[blockquote\](.+?)\[\/blockquote\]\s+/is", "", $quotecontent);
        echo $quotecontent;
        echo "[/quote]";
        echo "\n";
    }
    if (isset($_POST["postRaw"]) && strlen($_POST["postRaw"]) <= $config['maxCharsPerPost'])
    {
        echo formatPost(htmlspecialchars_decode($_POST["postRaw"]));
    }
}
?>
