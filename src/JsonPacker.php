<?php
/**
 *  Fluent-Logger-PHP
 *
 *  Copyright (C) 2011 - 2012 Fluent-Logger-PHP Contributors
 *
 *     Licensed under the Apache License, Version 2.0 (the "License");
 *     you may not use this file except in compliance with the License.
 *     You may obtain a copy of the License at
 *
 *         http://www.apache.org/licenses/LICENSE-2.0
 *
 *     Unless required by applicable law or agreed to in writing, software
 *     distributed under the License is distributed on an "AS IS" BASIS,
 *     WITHOUT WARRANTIES OR CONDITIONS OF ANY KIND, either express or implied.
 *     See the License for the specific language governing permissions and
 *     limitations under the License.
 */
namespace Fluent\Logger;

class JsonPacker implements PackerInterface
{
    public function __construct()
    {
    }

    /**
     * pack entity as a json string.
     *
     * @param Entity $entity
     * @return string
     */
    public function pack(Entity $entity)
    {
        $data = $entity->getData();
        if (is_array($data) && $this->isList($data)) {
            // json_encode() writes an empty or sequential array as a JSON array.
            // Fluentd needs the record to be a map.
            $data = (object) $data;
        }

        return json_encode(array($entity->getTag(), $entity->getTime(), $data));
    }

    /**
     * check whether json_encode() would write the array as a JSON array.
     * only those are cast. casting other arrays can lose keys like "" on PHP 5.
     *
     * @param array $data
     * @return bool true if the keys are 0, 1, 2 and so on
     */
    private function isList(array $data)
    {
        if ($data && !array_key_exists(0, $data)) {
            // most records have string keys. PHP 5 would copy the array in foreach
            return false;
        }

        $i = 0;
        foreach ($data as $key => $value) {
            if ($key !== $i++) {
                return false;
            }
        }

        return true;
    }
}