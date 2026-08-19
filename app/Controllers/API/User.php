<?php

namespace App\Controllers\API;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;
//use CodeIgniter\HTTP\Response;
//use CodeIgniter\RESTful\ResourceController;
//use CodeIgniter\API\ResponseTrait;
//use Exception;
//use ReflectionException;

class User extends BaseController
{
	/*public function register(): string
	{
		return '2';
	}*/
	public function register()
	{
/*
		return '3';
		$rules = [
			'name' => 'required',
			'email' => 'required|min_length[6]|max_length[50]|valid_email|is_unique[user.email]',
			'password' => 'required|min_length[6]|max_length[255]'
		];

		$input = $this->getRequestInput($this->request);
		if (!$this->validateRequest($input, $rules)) {
			return $this->getResponse(
						$this->validator->getErrors(),
						ResponseInterface::HTTP_BAD_REQUEST
				);
		}

		$userModel = new UserModel();
		$userModel->save($input);
*/		//return 'hello';

		$input = $this->getRequestInput($this->request);
		if(!isset($input['email']))
		{
			$input['email'] = 'ricardo.pool@outlook.com';
		}
		return $this->getJWTForUser(
				$input['email'],
				ResponseInterface::HTTP_CREATED
		);
	}
	private function getJWTForUser(string $emailAddress, int $responseCode = ResponseInterface::HTTP_OK) 
	{
		//return 'hello2';
		try {
			//$model = new UserModel();
			//$user = $model->findUserByEmailAddress($emailAddress);
			//unset($user['password']);

			helper('jwt');

			return $this->getResponse(
					[
						'message' => 'User authenticated successfully',
						//'user' => $user,
						'access_token' => getSignedJWTForUser($emailAddress)
					],
					$responseCode
				);
		} catch (Exception $ex) {
			return $this->getResponse(
					[
						'error' => $ex->getMessage(),
					],
					$responseCode
				);
		}
	}
}