<!doctype html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <link rel="icon" type="image/svg+xml" href="/favicon.svg" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <script src="https://cdn.tailwindcss.com"></script>
    <title>php-tailwind-form</title>
  </head>
<body class="bg-[linear-gradient(to_bottom_left,#8b5cf6,#ec4899)] min-h-screen flex flex-col items-center justify-start pt-10 gap-6">
  <?php
   print_r($_POST);
   echo "<pre>".print_r($_FILES,true)."</pre>";
   echo "</br>";
  ?>
<div class="border-2 border-black p-10 bg-white rounded-lg w-1/2 h-1/2">
  <h1 class="text-3xl font-medium mb-2 border-b-2 border-b-pink-800">Registration</h1>
  <form method="post" action="index.php" class="flex flex-col justify-evenly gap-4" enctype="multipart/form-data">
  <div class="grid grid-cols-2 gap-4 gap-x-5 mt-3">
    <div class="flex flex-col items-start">
      <label class="text-2xl font-normal">Full Name</label>
      <input type="text" name="name" placeholder="Enter your name" class="w-full border-2 p-1 border-gray-300" />
    </div>

    <div class="flex flex-col items-start">
      <label class="text-2xl font-normal">Email</label>
      <input type="email" name="email" placeholder="Enter your email" class="w-full border-2 p-1 border-gray-300" />
    </div>

    <div class="flex flex-col items-start">
      <label class="text-2xl font-normal">Password</label>
      <input type="password" name="password" placeholder="Enter your password" class="w-full border-2 p-1 border-gray-300" />
    </div>

    <div class="flex flex-col items-start">
      <label class="text-2xl font-normal">Username</label>
      <input type="text" name="username" placeholder="Enter your username" class="w-full border-2 p-1 border-gray-300" />
    </div>

    <div class="flex flex-col items-start">
      <label class="text-2xl font-normal">Phone Number</label>
      <input type="number" name="phone-number" placeholder="Enter your number" class="w-full border-2 p-1 border-gray-300" />
    </div>

    <div class="flex flex-col items-start">
      <label class="text-2xl font-normal">Confirm Password</label>
      <input type="number" name="confirm-password" placeholder="Confirm your password" class="w-full border-2 p-1 border-gray-300" />
    </div>
  </div>
  <div class="flex flex-col gap-4">
    <h3 class="text-2xl font-normal">Gender</h3>
    <div class="flex flex-row gap-9 items-start">
    <div>
      <input type="radio" name="gender" class="w-5"/>
      <label class="text-2xl font-normal">Male</label>
    </div>
    <div>
      <input type="radio" name="gender"/>
      <label class="text-2xl font-normal">Female</label>
    </div>
    <div>
      <input type="radio" name="gender"/>
      <label class="text-2xl font-normal">Prefer not to say</label>
    </div>
    </div>
  </div>
  <input type="file" name="file"/>
    <button type="submit" class="w-full mx-auto bg-[linear-gradient(to_bottom_left,#8b5cf6,#ec4899)] text-white px-4 py-1 rounded-xl">SUBMIT</button>
  </form>
 </div>
</body>
</html>
