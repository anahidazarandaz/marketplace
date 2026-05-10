<?php

namespace hesabro\task\models;

use hesabro\task\models\Token;
use Yii;
use yii\web\IdentityInterface;
use yii\behaviors\TimestampBehavior;
use hesabro\task\models\Profile;
/**
 * This is the model class for table "users".
 *
 * @property int $id
 * @property string $full_name
 * @property string $email
 * @property int $status
 * @property int $role
 * @property string|null $avatar_url
 * @property string|null $phone
 * @property int $created_at
 * @property int|null $last_login_at
 * @property string $password_hash
 * @property string $auth_key

 */
class User extends \yii\db\ActiveRecord implements IdentityInterface
{


    /**
     * {@inheritdoc}
     */
    const STATUS_ACTIVE = "1";
    const STATUS_DEACTIVE = "0";

    const ROLE_USER = "0";
    const ROLE_ADMIN = "1";
    const ROLE_TEAMLEADER = "2";

    const ROLES = [self::ROLE_ADMIN, self::ROLE_USER, self::ROLE_TEAMLEADER];
    const STATUSES = [self::STATUS_ACTIVE, self::STATUS_DEACTIVE];


    public function behaviors()
    {
        return [
            'timestamp' => [
                'class' => \yii\behaviors\TimestampBehavior::class,
                'createdAtAttribute' => 'created_at',
                'updatedAtAttribute' => false,
                'value' => function () {
                    return time();
                },
            ],
        ];
    }




    public static function tableName()
    {
        return '{{%users}}';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['full_name','avatar_url', 'phone', 'created_at', 'last_login_at','auth_key'], 'default', 'value' => null],
            [['email', 'role', 'status', 'password_hash'], 'required','message'=>'نمی تواند خالی باشد' ],
            [['role', 'status', 'created_at', 'last_login_at'], 'integer','message'=>'باید عددی باشد'],
            [['full_name'], 'string', 'max' => 100,'message'=>'نمی تواند بیشتر از 100 کارکتر باشد'],
            [['email'], 'string', 'max' => 150,'message'=>'نمی تواند بیشتر از 150 کارکتر باشد'],
            [['avatar_url'], 'string', 'max' => 50,'message'=>'نمی تواند بیشتر از 50 کارکتر باشد'],
            [['phone'], 'string', 'max' => 11,'message'=>'نمی تواند بیشتر از 11 کارکتر باشد'],
            [['password_hash'], 'string', 'max' => 255,'message'=>'نمی تواند بیشتر از 255 کارکتر باشد'],
            [['email'], 'unique','message'=>'قبلن ثبت شده'],
            ['role','in','range'=>[self::ROLE_USER,self::ROLE_ADMIN,self::ROLE_TEAMLEADER],'message'=>'معتبر نیست'],
            ['status','in','range'=>[self::STATUS_ACTIVE,self::STATUS_DEACTIVE],'message'=>'معتبر نیست']
        ];
    }


    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'full_name' => 'نام',
            'email' => 'ایمیل',
            'role' => 'نقش',
            'status' => 'وظعیت',
            'avatar_url' => 'عکس پروفایل',
            'phone' => 'شماره موبایل',
            'created_at' => 'Created At',
            'last_login_at' => 'Last Login At',
            'password_hash' => 'پسورد',
            'auth_key'=>'authKey'
        ];
    }



    public static function findIdentity($id)
    {
        return static::findOne([
            'id' => $id,
            'status' => self::STATUS_ACTIVE
        ]);
    }



     public function getId()
    {
        return $this->id;
    }

     public function getAuthKey()
    {
        return $this->auth_key;
    }


    public function validateAuthKey($authKey)
    {
        return $this->auth_key===$authKey;

    }

    public function validatePassword($password){
        return Yii::$app->security->validatePassword($password,$this->password_hash);

    }

    public static function findByEmail($email){
         return static::findOne([
             'email'=>$email,
             'status'=>static::STATUS_ACTIVE
         ]);
    }
    public function getProfile(){
        return Profile::findOne(['user_id'=>(int) $this->id]);
     }

    public static function findIdentityByAccessToken($token, $type = null)
    {
        return null;
    }

}
