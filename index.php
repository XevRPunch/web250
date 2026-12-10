<!DOCTYPE html>

<html lang="en">
  <head>
    <title>Xev Punch WEB-250</title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/web250.css">
  </head>

  <body>
    <h1>Xev Punch's WEB-250 Site</h1>
    <p>Website for the assignments of WEB-250: Database Driven Websites at AB-Tech.</p>
    <?php echo "<p>A random two-digit number: " . rand(10,99) . "</p>" ?>
    <a href="#latest" id="latest-button">Latest Assignment</a>
    <p>(Apologies if I forget to update the latest assignment link...)</p>
    <ol>
      <a href="asgn01/bike-challenge/challenge-01.php"><li>Asgn-01</li></a>

      <li>Asgn-02
        <ul>
          <a href="asgn-02-inheritance/challenge-02-inheritance.php"><li>Inheritance</li></a>
          <a href="asgn-02-inheritance/challenge-03-oac.php"><li>Object Access Control</li></a>
        </ul>
      </li>

      <a href="asgn03-static/"><li>Asgn-03: Static</li></a>

      <li>Asgn-04
        <ul>
          <a href="asgn04-constructors/constructor.php"><li>Constructor</li></a>
          <a href="asgn04-constructors/constructor-arguments.php"><li>Constructor Arguments</li></a>
          <a href="asgn04-constructors/autoload.php"><li>Autoload</li></a>
        </ul>
      </li>

      <li>Asgn-05
        <ul>
          <a href="asgn05-bike-and-bird-challenge/asgn05-bike/public/"><li>Bike Challenge</li></a>
          <a href="asgn05-bike-and-bird-challenge/asgn05-bird/public/"><li>Bird Challenge</li></a>
        </ul>
      </li>

      <a href="asgn07/public/"><li>Asgn-07 - PHP OOP Databases</li></a>

      <li>Asgn-08
        <ul>
          <a href="debugging_setup/index.php"><li>Debugging Setup</li></a>
          <a href="asgn08/public/index.php"><li>WNC Birds Active Record</li></a>
        </ul>
      </li>

      <a href="asgn09/public/birds.php"><li>Asgn-09 - Create</li></a>

      <a href="asgn10/public/birds.php"><li>Asgn-10 - Update and Delete</li></a>

      <a href="asgn11/public/birds.php"><li>Asgn-11 - Members, Login, and Bird Permissions</li></a>

      <a href="asgn12/public/birds.php"><li>Asgn-12 - Admin</li></a>

      <a href="asgn13/public/birds.php"><li>Asgn-13 - Using a Web API</li></a>

      <a href="asgn14/index.php"><li id="latest">Asgn-14 - Build a PDO coding tool using AI</li></a>
    </ol>
  </body>

</html>
