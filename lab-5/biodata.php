<!--
Matric Number: A210467
Name: Chin Yan Min
-->
<!DOCTYPE html>
<html>
<head>
  <title>Validate Biodata</title>
</head>
<body>
<h1>Validate Biodata</h1>
<hr>
<form action="validate_biodata.php" method="post" enctype="multipart/form-data">
  <table border="1" cellpadding="10">
    <tr>
      <td>Name:</td>
      <td><input type="text" name="name" placeholder="Insert your name" pattern="([A-Z][a-z]*\s*)+" title="Name must be in Title Case (e.g. Lee Chong Wei)" autofocus required></td>
    </tr>
    <tr>
      <td>Age:</td>
      <td><input type="number" name="age" min="0" max="100" step="1" required></td>
    </tr>
    <tr>
      <td>Gender:</td>
      <td></label><input type="radio" name="gender" value="male" checked required>Male</label>
        </label><input type="radio" name="gender" value="female" required>Female</label>
      </td>
    </tr>
    <tr>
      <td>Address:</td>
      <td><textarea name="address" cols="50" rows="5" placeholder="Insert your address" required></textarea></td>
    </tr>
    <tr>
      <td>Email:</td>
      <td><input type="email" name="email" pattern=".*@.*[Uu][Kk][Mm].*.my" placeholder="name@siswa.ukm.edu.my" required></td>
    </tr>
    <tr>
      <td>Date of Birth:</td>
      <td><input type="date" name="dob" required></td>
    </tr>
    <tr>
      <td>Height:</td>
      <td><input type="range" name="height" id="heightId" min = "100" max = "200" value = "150" oninput="outputId.value = heightId.value" required><output id="outputId">150</output>cm</td>
    </tr>
     <tr>
      <td>Tel:</td>
      <td><input type="tel" name="phone" pattern="(\+60\0060)[0-9]{2}-[0-9]{7}" placeholder="+60##-#######" required></td>
    </tr>
     <tr>
      <td>My Favorite Colour:</td>
      <td><input type="color" name="color" value="##008000" required></td>
    </tr>
    <tr>
      <td>FB/TW/IG:</td>
      <td><input type="url" name="fbtwig" placeholder="https://www.facebook.com/yourpage" required></td>
    </tr>
    <tr>
      <td>My Face Photo:</td>
      <td><input type="file" name="photo" accept="image/*" required></td>
    </tr>
    <tr>
      <td>My University:</td>
      <td><select name="university" required>
        <option value="" selected>Select</option>
        <option value="UPM">Universiti Putra Malaysia</option>
        <option value="UKM">Universiti Kebangsaan Malaysia</option>
        <option value="UM">Universiti Malaya</option>
        <option value="USM">Universiti Sains Malaysia</option>
         <option value="UTM">Universiti Teknologi Malaysia</option>
      </select></td>
    </tr>
  </table>
<hr>
<input type="hidden" name="matricnum" value="a210467">
<button type="submit" name="biodata_form" value="Submit">Submit</button>
<input type="reset" value="Reset">
</form>
 
</body>
</html>
