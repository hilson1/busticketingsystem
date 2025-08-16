<?php
include 'head.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style type="text/css">
    	.comment-box {
    background: #f9f9f9;
    padding: 20px;
    border-radius: 8px;
}
#comment-content {
    width: 100%;
    height: 100px;
    resize: none;
}
button {
    background: #007bff;
    color: #fff;
    border: none;
    padding: 8px 16px;
    cursor: pointer;
}

    </style>
    <title>Comment Box</title>
</head>
<body>
    <div class="comment-box">
        <h2 class="comment-title">Feedback and Reviews HERE:</h2>
        <form id="comment-form">
            <textarea id="comment-content" placeholder="Write your comment"></textarea>
            <button type="submit">Submit</button>
        </form>
        <div id="comments"></div>
    </div>
    <script >
    	const commentForm = document.getElementById('comment-form');
const commentContent = document.getElementById('comment-content');
const commentsContainer = document.getElementById('comments');

commentForm.addEventListener('submit', (e) => {
    e.preventDefault();
    const comment = commentContent.value;
    if (comment.trim() !== '') {
        const commentElement = document.createElement('p');
        commentElement.textContent = comment;
        commentsContainer.appendChild(commentElement);
        commentContent.value = ''; // Clear the textarea
    }
});

    </script>
</body>
</html>


<?php
include 'footer.php';
?>
</body>

</html>