<?php
$user = App\Models\User::where('email','testadmin@test.com')->first();
$user->password = bcrypt('password123');
$user->save();
echo 'Password updated for: ' . $user->email;
