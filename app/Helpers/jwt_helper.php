<?php

//use App\Models\UserModel;
//use Config\Services;
use Firebase\JWT\JWT;

function getJWTFromRequest($authenticationHeader): string
{
	if (is_null($authenticationHeader)) { //JWT is absent
		throw new Exception('Missing or invalid JWT in request');
	}
	//JWT is sent from client in the format Bearer XXXXXXXXX
	return explode(' ', $authenticationHeader)[1];
}
/*
function validateJWTFromRequest(string $encodedToken)
{
	$key = Services::getSecretKey();
	$decodedToken = JWT::decode($encodedToken, $key, ['HS256']);
	$userModel = new UserModel();
	$userModel->findUserByEmailAddress($decodedToken->data->email);
}*/

function getSignedJWTForUser(string $email)
{
	$issuedAtTime = time();
	$tokenTimeToLive = getenv('JWT_TIME_TO_LIVE');
	$tokenExpiration = $issuedAtTime + $tokenTimeToLive;    // expire time in seconds
	$notBeforeClaim = $issuedAtTime + 10;                   // not before in seconds
	//$pvtKey = Services::getPrivateKey();                    // get RSA private key (NOT IN USE)
	$payload = [
		"iss" => getenv('JWT_ISS'), // https://datatracker.ietf.org/doc/html/rfc7519#section-4.1.1
		"sub" => "rpool",  // https://datatracker.ietf.org/doc/html/rfc7519#section-4.1.2
		"aud" => "web-browser",
		'exp' => $tokenExpiration,
		"nbf" => $notBeforeClaim,
		'iat' => $issuedAtTime,
		'jti' => base64_encode(random_bytes(16)), // https://datatracker.ietf.org/doc/html/rfc7519#section-4.1.7
		"data" => array(
			'email' => $email,
		)
	];

	$jwt = JWT::encode($payload, getenv('JWT_SECRET_KEY'), 'HS256');
	return $jwt;
}