<?php

namespace Gofee\SDK\Exceptions;

use Exception;

class GofeeException extends Exception
{
    protected $response;

    public function __construct(string $message, $response = null)
    {
        parent::__construct($message);
        $this->response = $response;
    }

    public function getResponse()
    {
        return $this->response;
    }
}
