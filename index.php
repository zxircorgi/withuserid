<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="save.php" method="post">
        <h1>REGISTRATION</h1>
        <input type="text" name="FN" placeholder="Enter your First Name" required/>
        <input type="text" name="MN" placeholder="Enter your Middle Name" required/>
        <input type="text" name="LN" placeholder="Enter your Last Name" required/>
        <input type="email" name="EM" placeholder="Enter your Email Address" required/>
        <input type="password" name="PW" placeholder="Enter your Password" required/>
        
        
    
        <input type="submit" name="save" value="CREATE" class="btn btn-success"/>
        </form>
</body>