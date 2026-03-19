<?php
Yii::setAlias('@common', dirname(__DIR__));
Yii::setAlias('@frontend', dirname(dirname(__DIR__)) . '/frontend');
Yii::setAlias('@backend', dirname(dirname(__DIR__)) . '/backend');
Yii::setAlias('@console', dirname(dirname(__DIR__)) . '/console');

Yii::setAlias('@subModules', dirname(dirname(__DIR__)) . '/subModules');
Yii::setAlias('@ProductManagement', '@subModules/product_management/src');
Yii::setAlias('@Inventory', '@subModules/inventory/src');