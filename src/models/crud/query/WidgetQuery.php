<?php

namespace hrzg\widget\models\crud\query;

/**
 * This is the ActiveQuery class for [[\hrzg\widget\models\crud\Widget]].
 *
 * @see \hrzg\widget\models\crud\Widget
 *
 * @extends \yii\db\ActiveQuery<\hrzg\widget\models\crud\WidgetContent>
 */
class WidgetQuery extends \yii\db\ActiveQuery
{
    /**
     * {@inheritdoc}
     *
     * @return \hrzg\widget\models\crud\WidgetContent[]|array
     */
    public function all($db = null)
    {
        return parent::all($db);
    }

    /**
     * {@inheritdoc}
     *
     * @return \hrzg\widget\models\crud\WidgetContent|array|null
     */
    public function one($db = null)
    {
        return parent::one($db);
    }
}
