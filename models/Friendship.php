<?php

namespace app\models;

use Yii;
use yii\db\ActiveRecord;

class Friendship extends ActiveRecord
{
    public static function tableName()
    {
        return 'friendship';
    }

    public function rules()
    {
        return [
            [['user_id', 'friend_id'], 'required'],
            [['user_id', 'friend_id'], 'integer'],
            [['created_at'], 'safe'],
            [['user_id', 'friend_id'], 'unique', 'targetAttribute' => ['user_id', 'friend_id']],
            [['user_id'], 'exist', 'skipOnError' => true, 'targetClass' => User::class, 'targetAttribute' => ['user_id' => 'id']],
            [['friend_id'], 'exist', 'skipOnError' => true, 'targetClass' => User::class, 'targetAttribute' => ['friend_id' => 'id']],
        ];
    }

    public function getUser()
    {
        return $this->hasOne(User::class, ['id' => 'user_id']);
    }

    public function getFriend()
    {
        return $this->hasOne(User::class, ['id' => 'friend_id']);
    }
}
