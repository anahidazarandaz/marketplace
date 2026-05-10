<?php

namespace hesabro\task\api\modules\v1\controllers;

use hesabro\task\models\Token;

use Codeception\Exception\Error;
use PHPUnit\Framework\Constraint\Count;
use TheSeer\Tokenizer\Exception;
use yii\rest\Controller;
use yii;
use yii\web\Response;
use yii\filters\ContentNegotiator;

class BaseApiController extends Controller
{

    public function behaviors()
    {
        $behaviors = parent::behaviors();
        $behaviors['contentNegotiator'] = [
            'class' => ContentNegotiator::class,
            'formats' => [
                'application/json' => Response::FORMAT_JSON,
            ],
        ];
        return $behaviors;
    }

    public function success(mixed $data, array $meta=null){
        $response=[
            'ok'=>true,
            'data'=>$data
        ];
        if($meta!==null){
            $response['meta']=$meta;
        }
        return $response;
    }

    public function error(string $message,int $code,array $details=null){
         $resspose=[
            'ok'=>false,
            'error'=>['message'=>$message]
        ];
        if(is_int($code) && $code>=100 && $code<=599){
            $resspose['error']['code']=$code;
            Yii::$app->response->statusCode=$code;
        }else{
            $resspose['error']['code']=404;
            Yii::$app->response->statusCode=404;
        }


        if($details!==null ){
            $resspose['error']['details']=$details;
        }

        return $resspose;
    }
//
  public function beforeAction($action)
  {
      if(parent::beforeAction($action)){
          try{
              return true;
          }catch (\Exception $e){
              return $this->error("$e->getMessage",Yii::$app->response->statusCode);
          }
      }
      return false;
  }



}
