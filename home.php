<?php 

session_start();


$username = '';

    $username = $_SESSION['name'];


    //for posting post

$noImgNote = '';

if($_SERVER['REQUEST_METHOD'] == 'POST'){

    if(empty($_FILES['postImg']) || empty($_POST['postCaption'])){

        $noImgNote = "Please upload a proper img and caption";
    }else{
        $_SESSION['postImg'] = $_FILES['postImg'];
    }

}


?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MDC CAST - home page</title>
    
    <link rel="stylesheet" href="home.css">
    <link rel="stylesheet" href="profilePanel.css">
    <link rel="stylesheet" href="changeProfilePanel.css">
    <link rel="stylesheet" href="post.css">
    <link rel="stylesheet" href="posting.css">
</head>
<body>
    
<div class="body">
    <header>
        <h2 class="logo">MDC CAST <br>Gallery</h2>
        <img src="" alt="" id="profileIcon">
    </header>



    <div class="profilePanel">
        <img src="" alt="" id="profileBackground">

    <button id="exit">X</button>

        <div class="pfpAndName">
            <img src="" alt="" id="profilePanelIcon">
            <h1 class="profileName"><?php echo$_SESSION['name']; ?></h1>
        </div>
    
        <div class="changeProfilePanel">
            
           
        <h1>Change your dagway</h1>
                <form method="POST" class="changeForm">
                <input type="file" id="selectPhotoInput" name="selectPhoto">
                <button type="submit">Change profile</button>
                </form>
           
        </div>
    </div>




    


        <div class="postContainer">
            <header  class="postHeader">
                <img src="" alt="" id="profilePost" <?php // pfp of poster ?>>
                <h1 class="postName">Name <?php // name of poster ?></h1>
                <p class="postCaption"><?php // caption of post ?></p>
            </header>

            <div class="postBody">
                <img src="" alt="">
            </div>
        </div>

          <div class="postContainer">
            <header  class="postHeader">
                <img src="" alt="" id="profilePost" <?php // pfp of poster ?>>
                <h1 class="postName">Allan <?php // name of poster ?></h1>
                <p class="postCaption"><?php // caption of post ?></p>
            </header>

            <div class="postBody">
                <img src="" alt="">
            </div>
        </div>


<!--This is where you post -->

<form method="POST" enctype="multipart/form-data">
        <div class="postPanel">

    
    <div class="step step1">
        <h2>Select Photo</h2>
        <input type="file" id="imageInput" accept="image/*" name="postImg">
    </div>

  
    <div class="step step2">
        <h2>Write Caption</h2>

        <img id="preview" />
        
        <textarea id="captionInput" placeholder="Say something..." name="postCaption"></textarea>
        <p><?php echo $noImgNote ?></p>
        <button id="submitPost" type="submit">Post</button>
    </div>

</div>
</form>


    

    <footer>
            <input type="text" id="searchBar" placeholder="search..">
            <button id="postBtn">+</button>
            <button id="ntfBtn">🕭</button>
    </footer>


</div>





<script src="profilePanel.js"></script>
<script src="changeProfile.js"></script>
<script src="postSearch.js"></script>
<script src="post.js"></script>
</body>
</html>
