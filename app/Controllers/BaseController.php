<?php

namespace App\Controllers;

use CodeIgniter\Controller;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Psr\Log\LoggerInterface;

/**
 * Class BaseController
 *
 * BaseController provides a convenient place for loading components
 * and performing functions that are needed by all your controllers.
 */
abstract class BaseController extends Controller
{
    /**
     * Instance of the main Request object.
     *
     * @var \CodeIgniter\HTTP\IncomingRequest
     */
    protected $request;

    /**
     * An array of helpers to be loaded automatically upon
     * class instantiation. These helpers will be available
     * to all other controllers that extend BaseController.
     *
     * @var list<string>
     */
    protected $helpers = [];

    // Session property
    protected $session;

    /**
     * Constructor logic for all controllers
     */
    public function initController(RequestInterface $request, ResponseInterface $response, LoggerInterface $logger)
    {
        // Do Not Edit This Line
        parent::initController($request, $response, $logger);

        // Load session service
        $this->session = \Config\Services::session();

        // Get the current language setting from session, default to 'en'
        $language = $this->session->get('lang') ?? 'en';

        // Store the language in session
        $this->session->set('lang', $language);

        // Set the locale using the language service
        $lang = \Config\Services::language();
        $lang->setLocale($language);
        

        // Optionally load a default language file globally
        // Uncomment the next line if you want 'emailform' always loaded
        // $lang->load('emailform');
    }
}
