<?php

require_once dirname(__DIR__) . '/Services/DomaineService.php';

class DomaineController
{
    private DomaineService $service;

    public function __construct()
    {
        $this->service = new DomaineService();
    }

    public function handleRequest(string $method, string $path): void
    {
        header('Content-Type: application/json');

        $path = rtrim($path, '/') ?: '/';

        if ($path !== '/domaines') {
            http_response_code(404);
            echo json_encode(['success' => false, 'message' => 'Route introuvable']);
            return;
        }

        try 
        {
            if (strtoupper($method) === 'GET') 
            {
                $this->listerDomaines();
                return;
            }

            if (strtoupper($method) === 'POST') 
            {
                $this->ajouterDomaine();
                return;
            }

            header('Allow: GET, POST');
            http_response_code(405);
            echo json_encode(['success' => false, 'message' => 'Méthode non autorisée']);
        } 
        catch (InvalidArgumentException $e) {
            http_response_code(400);
            echo json_encode(['success' => false, 'message' => $e->getMessage()]);
        } catch (PDOException $e) {
            http_response_code(500);
            echo json_encode(['success' => false, 'message' => 'Erreur MySQL : ' . $e->getMessage()]);
        } catch (Throwable $e) {
            http_response_code(500);
            echo json_encode(['success' => false, 'message' => $e->getMessage()]);
        }
    }

    public function listerDomaines(): void
    {
        echo json_encode($this->service->listerDomaines());
    }

    public function ajouterDomaine(): void
    {
        $input = json_decode(file_get_contents('php://input'), true) ?? [];
        echo json_encode($this->service->ajouterDomaine($input));
    }
}
