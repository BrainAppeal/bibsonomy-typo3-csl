<?php

/**
 *  PUMA/BibSonomy CSL (ext_bibsonomy_csl) is a TYPO3 extension which
 *  enables users to render publication lists from PUMA or BibSonomy in
 *  various styles.
 *
 *  Copyright notice
 * (c) 2022 Kevin Choong <choong.kvn@gmail.com>
 *          Sebastian Böttger <boettger@cs.uni-kassel.de>
 *
 *  HothoData GmbH (http://www.academic-puma.de)
 *  Knowledge and Data Engineering Group (University of Kassel)
 *
 *  All rights reserved
 *
 *  This program is free software: you can redistribute it and/or modify
 *  it under the terms of the GNU General Public License as published by
 *  the Free Software Foundation, either version 3 of the License, or
 *  (at your option) any later version.
 *
 *  This program is distributed in the hope that it will be useful,
 *  but WITHOUT ANY WARRANTY; without even the implied warranty of
 *  MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
 *  GNU General Public License for more details.
 *
 *  You should have received a copy of the GNU General Public License
 *  along with this program.  If not, see <http://www.gnu.org/licenses/>.
 */

namespace AcademicPuma\ExtBibsonomyCsl\Controller;

use AcademicPuma\ExtBibsonomyCsl\Utils\ApiUtils;
use AcademicPuma\ExtBibsonomyCsl\Utils\BackendUtils;
use AcademicPuma\RestClient\Config\DocumentType;
use GuzzleHttp\Exception\GuzzleException;
use Psr\Http\Message\ResponseInterface;
use TYPO3\CMS\Core\Http\Response;

/**
 * DocumentController
 */
class DocumentController extends ApiActionController
{

    /**
     * action show
     *
     * @param string $intraHash
     * @param string $fileName
     * @param string $userName
     * @throws GuzzleException
     */
    public function showAction(string $intraHash, string $fileName, string $userName): ResponseInterface
    {
        // create API accessor and REST client
        $this->makeAccessor();
        $client = ApiUtils::getRestClient($this->accessor, $this->settings);

        $apiResponse = $client->getDocumentFile($userName, $intraHash, $fileName, DocumentType::LARGE_PREVIEW)->getQuery();
        if ($apiResponse->getStatusCode() === 200) {
            $response = new Response();
            $response = $response
                ->withHeader('Content-Disposition', 'attachment; filename="' . basename($fileName) . '.jpg"')
                ->withHeader('Content-Type', 'image/jpeg');
            $response->getBody()->write((string)$apiResponse->getStream());
            return $response;
        }

        return (new Response())->withStatus(404);
    }

    /**
     * action download
     *
     * @param string $intraHash
     * @param string $fileName
     * @param string $userName
     * @throws GuzzleException
     */
    public function downloadAction(string $intraHash, string $fileName, string $userName): ResponseInterface
    {
        $this->makeAccessor();
        $client = ApiUtils::getRestClient($this->accessor, $this->settings);
        $apiResponse = $client->getDocumentFile($userName, $intraHash, $fileName)->getQuery();

        if ($apiResponse->getStatusCode() === 200) {
            $response = new Response();
            $response = $response
                ->withHeader('Content-Type', BackendUtils::getMimeType($fileName))
                ->withHeader('Content-Disposition', 'inline; filename="' . $fileName . '"');
            $response->getBody()->write((string)$apiResponse->getStream());
            return $response;
        }

        $response = new Response();
        $response = $response->withHeader('Content-Type', 'text/plain');
        $response->getBody()->write('Unable to retrieve the requested document. Please try again later.');
        return $response;
    }
}
