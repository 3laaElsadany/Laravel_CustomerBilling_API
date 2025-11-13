<?php

namespace App\Http\Filters;

class  ApiFilter
{

  protected $safeParams = [];

  protected $columnMap = [];

  protected $operatorMap = [];

  public function transform($request)
  {
    $queryItems = [];

    foreach ($this->safeParams as $param => $operators) {
      $query = $request->query($param);

      if (!isset($query)) {
        continue;
      }
      $column = $this->columnMap[$param] ?? $param;
      foreach ($operators as $operator) {
        if (isset($query[$operator])) {
          $queryItems[] = [$column, $this->operatorMap[$operator], $query[$operator]];
        }
      }
    }

    return $queryItems;
  }
}
