<!DOCTYPE html>
<html>
    <head>
        <title>LOGIN</title>

        <style>
           body{
               background:brown;
               display:flex;
               justify-content:center;
               align-items:center;
               height:100vh;   
           }
             {
                 font-family:sans-serif;
                 box-sizing:border-box;
             }
             form{
                 width: 400px;
                 border: 2px solid #cc;
                 padding:20px;
                 background:#fff;
                 border-radius: 15px;

             }

             h2{
                 text-align: center;
                 margin-bottom:40px;
             }

             input{
                 display: block;
                 border:2px solid #cc;
                 width: 95%;
                 padding: 10px;
                 margin:10px auto;
                 border-radius:5px;
             }
             label{
                 color: #888;
                 font-size:18px;
                 padding:10px;

             }

             button{
                 float:right;
                 background:#555;
                 padding: 10px 15px;
                 color:#fff;
                 border-radius: 5px;
                 margin-right:10px;
                 border:none;
             }
             button:hover{
                 opacity:.7;

             }
             .error{
                 background: #F2DEDE;
                 color:#A94442;
                 padding: 10px;
                 width: 95%;
                 border-raduis: 5px;
                 margin: 20px auto;
             }
  </style>                 
</head>
<body>
   <form action="" method="POST">
       <h2> LOGIN</h2>
       <?php if (isset($_POST['error'])) {?>
        <p class="error"><?php echo $_POST['error']; ?></p>
       <?php }?>
       <label>User Name</label>
       <input type="text" name="uname" placeholder="User Name"><br>

       <label>User Name</label>
       <input type="password" name="password" placeholder="password"><br>

       <button type="submit">login</button>

       <?php
       include "bd_conn.php";

       if(isset($_GET['uname']) && isset($_GET['password'])) {
           function validate($data){
               $data= trim($data);
               $data=stripslashes($data);
               $data=htmlspecialchars($data);
               return $data;
           }
           $uname= validate($_POST['uname']);
           $pass=validate($_POST['password']);

           if(empty($uname)){
              header("Location: endex.php?error=User Name is required");
              exit();
           }else if(empty($pass)){
              header("Location: endex.php?error=Password is required");
              exit();
           }else{
              $sql="SELECT * FROM Users WHERE user_name='$uname' AND password='$pass'";

              $result=mysqli_query($conn,$sql);

              if(mysqli_num_rows($result)){
                  echo "hello";
              }
           }
           
       }
        ?>
   </form>
</body>
</html>