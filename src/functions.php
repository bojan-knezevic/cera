<?php
function generateActivationKey(string $email): string
{
    return sha1(uniqid(mt_rand(10000, 99999), true).time().$email);
}

function generateActivationLink(string $email, string $key): string
{
    return "localhost/cera/auth/activation?email=" . urlencode($email) . "&code=" . urlencode($key);
}