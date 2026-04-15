<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Profile Generator</title>

<style>
body { font-family: Arial; background:#f4f4f9; padding:20px; }
.container { max-width:600px; margin:auto; background:#fff; padding:20px; border-radius:8px; }
button { width:100%; padding:10px; background:#4CAF50; color:white; border:none; }
.profile { margin-top:20px; padding:20px; background:#e3f2fd; }
</style>

</head>
<body>

<div class="container">
<h1>Profile Generator</h1>

<form method="POST" action="/generate">

<label>Name:</label>
<input type="text" name="name">

<label>Age:</label>
<input type="number" name="age">

<label>Course:</label>
<input type="text" name="course">

<label>Hobbies:</label><br>
<input type="checkbox" name="hobbies[]" value="Reading"> Reading<br>
<input type="checkbox" name="hobbies[]" value="Gaming"> Gaming<br>
<input type="checkbox" name="hobbies[]" value="Sports"> Sports<br>
<input type="checkbox" name="hobbies[]" value="Music"> Music<br>
<input type="checkbox" name="hobbies[]" value="Traveling"> Traveling<br>

<label>Bio:</label>
<textarea name="bio"></textarea>

<button type="submit">Generate Profile</button>
</form>

</div>

</body>
</html>