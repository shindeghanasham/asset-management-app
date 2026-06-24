<?php
/**
 * Base Model
 * All models extend this class and get a Database instance.
 */

abstract class BaseModel
{
    protected Database $db;

    public function __construct()
    {
        $this->db = Database::getInstance();
    }
}