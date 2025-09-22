<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>

    <main>
    <form action="htmp-php-demo/form.php" method="post">
        <lable for="firstname"> Firstname?</lable>
        <input id="firstname" type="text" name="firstname" placeholder="Firstname...">

        <lable for="Lastname">Lastname? </lable>
        <input id="lastname" type="text" name="lastname" placeholder="lastname...">

        <lable for="favouritepet">Favourite Pet</lable>
        <select id="favouritepet" name="favouritepet">
            <option value="none">None</option>
            <option value="dog">Dog</option>
            <option value="cat">Cat</option>
            <option value="bird">Bird</option>
        </select>

        <button type="submit">Submit</button>

    </form>
    
</body>
</html>
