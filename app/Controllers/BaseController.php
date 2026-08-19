<?php

namespace App\Controllers;

use CodeIgniter\Controller;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Psr\Log\LoggerInterface;

use CodeIgniter\HTTP\IncomingRequest;

/**
 * BaseController provides a convenient place for loading components
 * and performing functions that are needed by all your controllers.
 *
 * Extend this class in any new controllers:
 * ```
 *     class Home extends BaseController
 * ```
 *
 * For security, be sure to declare any new methods as protected or private.
 */
abstract class BaseController extends Controller
{
	/**
	 * Be sure to declare properties for any property fetch you initialized.
	 * The creation of dynamic property is deprecated in PHP 8.2.
	 */

	// protected $session;

	/**
	 * @return void
	 */
	public function initController(RequestInterface $request, ResponseInterface $response, LoggerInterface $logger)
	{
		// Load here all helpers you want to be available in your controllers that extend BaseController.
		// Caution: Do not put the this below the parent::initController() call below.
		// $this->helpers = ['form', 'url'];

		// Caution: Do not edit this line.
		parent::initController($request, $response, $logger);

		// Preload any models, libraries, etc, here.
		// $this->session = service('session');
	}

	/**
	 * Virtuallfied
	 * This function will be used by your controllers to return JSON responses to the client.
	 * Don’t forget to import the ResponseInterface. [use CodeIgniter\HTTP\ResponseInterface;]
	 */
	protected function getResponse(array $responseBody, int $code = ResponseInterface::HTTP_OK)
	{
		return $this
			->response
			->setStatusCode($code)
			->setJSON($responseBody);
	}

	/**
	 * Virtuallified
     * Checks both fields in a request to get its content
     * Don’t forget to import the IncomingRequest class. [use CodeIgniter\HTTP\IncomingRequest;]
     */
    public function getRequestInput(IncomingRequest $request){
        $input = $request->getPost();
        if (empty($input)) {
            //convert request body to associative array
            $input = json_decode($request->getBody(), true);
        }
        return $input;
    }
}
