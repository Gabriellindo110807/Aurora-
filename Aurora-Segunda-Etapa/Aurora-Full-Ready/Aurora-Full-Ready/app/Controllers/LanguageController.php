<?php
namespace App\Controllers;
use App\Core\Controller;
use App\Core\Lang;
class LanguageController extends Controller {
    public function switch() {
        Lang::current();
        $this->redirect('/');
    }
}
