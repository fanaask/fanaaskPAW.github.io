<?php

namespace App\Controller;

use App\Entity\Forecast;
use App\Service\WeatherUtil;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Attribute\MapQueryParameter;
use Symfony\Component\Routing\Attribute\Route;

final class WeatherApiController extends AbstractController
{
    #[Route('/api/v1/weather', name: 'app_weather_api')]
    public function index(
        WeatherUtil $util,
        #[MapQueryParameter] string $city = 'Szczecin',
        #[MapQueryParameter] string $country = 'PL',
        #[MapQueryParameter] string $format = 'json',
        #[MapQueryParameter ('twig')] bool $twig = false,
    ): Response
    {
        $forecast = $util->getWeatherForCountryAndCity($country, $city);

        if ($format === 'csv') {
            if ($twig) {
                return $this->render('weather_api/index.csv.twig', [
                    'city' => $city,
                    'country' => $country,
                    'forecast' => $forecast,
                ]);
            }
            $lines = [
                implode(',', ['city', 'country', 'date', 'celsius', 'fahrenheit', 'pressure', 'wind', 'humidity']),
            ];
            foreach ($forecast as $m) {
                $lines[] = sprintf(
                    '%s,%s,%s,%s,%s,%s,%s,%s',
                    $city,
                    $country,
                    $m->getDate()->format('Y-m-d'),
                    $m->getTemperature(),
                    $m->getFahrenheit(),
                    $m->getPressure(),
                    $m->getWind(),
                    $m->getHumidity(),
                );
            }
            return new Response(
                implode("\n", $lines),
            );
        }

        if ($twig) {
            return $this->render('weather_api/index.json.twig', [
                'city' => $city,
                'country' => $country,
                'forecast' => $forecast,
            ]);
        }

        return $this->json([
            'city' => $city,
            'country' => $country,
            'forecast' => array_map(fn(Forecast $m) => [
                'date' => $m->getDate()->format('Y-m-d'),
                'celsius' => $m->getTemperature(),
                'fahrenheit' => $m->getFahrenheit(),
                'pressure' => $m->getPressure(),
                'wind' => $m->getWind(),
                'humidity' => $m->getHumidity(),
            ], $forecast),
        ]);
    }
}
