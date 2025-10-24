<?php

namespace App\Controllers;

use CodeIgniter\Controller;

class LanguageController extends Controller
{
    public function setLanguage()
    {
        $lang = $this->request->getPost('language');
        $allowed = ['en', 'ar', 'so'];
    
        if (in_array($lang, $allowed)) {
            session()->set('lang', $lang);
        }
    
        return redirect()->back();
    }
    
    
    
    
}
