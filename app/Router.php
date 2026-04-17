<?php
class Router {
    private array $routes = [];
    public function get(string $p, $h): void  { $this->routes[]=compact('p','h')+['m'=>'GET']; }
    public function post(string $p, $h): void { $this->routes[]=compact('p','h')+['m'=>'POST']; }
    public function any(string $p, $h): void  { $this->routes[]=compact('p','h')+['m'=>'ANY']; }
    public function dispatch(): void {
        $url = trim($_GET['url']??'','/');
        $method = $_SERVER['REQUEST_METHOD'];
        foreach ($this->routes as $r) {
            $pat = '#^'.preg_replace('/\{[a-z_]+\}/','([^/]+)',trim($r['p'],'/')).'$#';
            if (($r['m']==='ANY'||$r['m']===$method) && preg_match($pat,$url,$m)) {
                array_shift($m);
                $handler = $r['h'];
                if (is_string($handler)) {
                    [$c,$a] = explode('@',$handler);
                    $callable = [new $c, $a];
                } elseif (is_array($handler) && count($handler)===2 && is_string($handler[0]) && is_string($handler[1])) {
                    $callable = [new $handler[0], $handler[1]];
                } else {
                    $callable = $handler;
                }
                if (!is_callable($callable)) {
                    throw new Exception('Route handler for "' . $r['p'] . '" is not callable.');
                }
                $callable(...$m);
                return;
            }
        }
        http_response_code(404);
        (new Controller)->view('errors/404');
    }
}
