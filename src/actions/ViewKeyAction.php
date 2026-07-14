<?php
/**
 * Файл класса ViewKeyAction
 *
 * @copyright Copyright (c) 2019, Ochen
 * @link https://ochen.digital
 */

namespace ochen\rest\actions;

use Exception;
use yii\web\Response;
use yii\web\HttpException;
use yii\web\NotFoundHttpException;
use yii\web\BadRequestHttpException;
use ochen\rest\Controller;
use ochen\model\exceptions\NotFoundModelException;
use ochen\model\formatters\ViewFormatter;

class ViewKeyAction extends Action
{
    /**
     * @var ViewFormatter
     */
    protected $formatter;

    /**
     * Конструктор действия вывода информации о сущности
     *
     * @param string $id
     * @param Controller $controller
     * @param ViewFormatter $service
     * @param array $config
     */
    public function __construct($id, Controller $controller, ViewFormatter $service, array $config = [])
    {
        $this->formatter = $service;
        parent::__construct($id, $controller, $config);
    }

    /**
     * Выполнение действия вывода информации о сущности
     *
     * @param integer $id
     * @return Response
     * @throws HttpException
     */
    public function run($id)
    {
        try {

            return $this->asJson(
                $this->formatter->asView($id)
            );

        } catch (HttpException $e) {
            throw $e;
        } catch (NotFoundModelException $e) {
            throw new NotFoundHttpException($e->getMessage(), $e->getCode(), $e);
        } catch (Exception $e) {
            throw new BadRequestHttpException($e->getMessage(), $e->getCode(), $e);
        }
    }
}
