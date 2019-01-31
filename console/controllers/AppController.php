<?php

namespace console\controllers;

use common\models\App;
use Da\User\Event\UserEvent;
use Da\User\Factory\MailFactory;
use Da\User\Model\User;
use Da\User\Service\UserCreateService;
use Yii;
use yii\console\Controller;
use Da\User\Traits\ContainerAwareTrait;
use yii\helpers\Console;


/**
 * Created by prabath.
 * Date: 1/31/19
 * Time: 06:19
 */
class AppController extends Controller
{
    use ContainerAwareTrait;


    function actionCreate($appname, $email, $password){
        $role = 'appadmin';
        $user = $this->make(
            User::class,
            [],
            ['scenario' => 'create', 'email' => $email, 'username' => $appname, 'password' => $password]
        );
        $mailService = MailFactory::makeWelcomeMailerService($user);

        if ($this->make(UserCreateService::class, [$user, $mailService])->run()) {
            $this->stdout(Yii::t('usuario', 'User has been created') . "!\n", Console::FG_GREEN);

            $this->assignRole($user, $role);

            $app = new App();
            $app->name = $appname;
            $app->owner = $user->id;
            $app->owner_email = $email;
            $app->apikey = md5(time() . $appname . $email . 'r$$123');
            $app->save();

            $this->stdout('APP ID: ' . $app->id . "\n", Console::FG_YELLOW);
            $this->stdout('APP Key: ' . $app->apikey . "\n", Console::FG_YELLOW);

        } else {
            $this->stdout(Yii::t('usuario', 'Please fix following errors:') . "\n", Console::FG_RED);
            foreach ($user->errors as $errors) {
                foreach ($errors as $error) {
                    $this->stdout(' - ' . $error . "\n", Console::FG_RED);
                }
            }
        }
    }

    protected function assignRole(User $user, $role)
    {
        $auth = Yii::$app->getAuthManager();
        if (false === $auth) {
            $this->stdout(
                Yii::t(
                    'usuario',
                    'Cannot assign role "{0}" as the AuthManager is not configured on your console application.',
                    $role
                ) . "\n",
                Console::FG_RED
            );
        } else {
            $userRole = $auth->getRole($role);
            if (null === $userRole) {
                $this->stdout(Yii::t('usuario', 'Role "{0}" not found. Creating it.') . "!\n", Console::FG_GREEN);
                $userRole = $auth->createRole($role);
                $auth->add($userRole);
            }
            $auth->assign($userRole, $user->id);
        }
    }
}