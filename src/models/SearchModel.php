<?php
/**
 * Файл класса SearchModel
 *
 * @copyright Copyright (c) 2017, Ochen
 * @link https://ochen.digital
 */

namespace ochen\rest\models;

use ochen\rest\data\Pagination;
use ochen\model\models\search\SearchForm;

/**
 * Поисковая модель для REST приложения с дополнительным указанием REST пагинатора.
 */
abstract class SearchModel extends SearchForm
{
    /**
     * @var int
     */
    public $offset = 0;
    /**
     * @var int
     */
    public $total = 10;

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['offset', 'total'], 'integer'],
        ];
    }

    /**
     * Сборка массива пагинации
     *
     * @return array|boolean
     */
    protected function buildPagination()
    {
        return [
            'class' => Pagination::class,
            'offset' => $this->offset,
            'pageSize' => $this->total,
        ];
    }
}
