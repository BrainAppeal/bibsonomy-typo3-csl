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
use TYPO3\CMS\Core\Http\PropagateResponseException;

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
     * @throws PropagateResponseException
     */
    public function showAction(string $intraHash, string $fileName, string $userName): ResponseInterface
    {
        $this->makeAccessor();
        $client = ApiUtils::getRestClient($this->accessor, $this->settings);

        $apiResponse = $client->getDocumentFile($userName, $intraHash, $fileName, DocumentType::LARGE_PREVIEW)->getQuery();
        if ($apiResponse->getStatusCode() !== 200) {
            throw new PropagateResponseException($this->responseFactory->createResponse(404), 1714478499);
        }

        $body = $this->streamFactory->createStream((string)$apiResponse->getStream());
        $response = $this->responseFactory->createResponse()
            ->withHeader('Cache-Control', 'private')
            ->withHeader('Content-Disposition', 'attachment; filename="' . basename($fileName) . '.jpg"')
            ->withHeader('Content-Type', 'image/jpeg')
            ->withHeader('Content-Length', (string)$body->getSize())
            ->withBody($body);

        throw new PropagateResponseException($response, 1714478500);
    }

    /**
     * action download
     *
     * @param string $intraHash
     * @param string $fileName
     * @param string $userName
     * @throws GuzzleException
     * @throws PropagateResponseException
     */
    public function downloadAction(string $intraHash, string $fileName, string $userName): ResponseInterface
    {
        $this->makeAccessor();
        $client = ApiUtils::getRestClient($this->accessor, $this->settings);
        $apiResponse = $client->getDocumentFile($userName, $intraHash, $fileName)->getQuery();

        if ($apiResponse->getStatusCode() !== 200) {
            $errorBody = $this->streamFactory->createStream('Unable to retrieve the requested document. Please try again later.');
            $errorResponse = $this->responseFactory->createResponse(502)
                ->withHeader('Content-Type', 'text/plain')
                ->withBody($errorBody);
            throw new PropagateResponseException($errorResponse, 1714478501);
        }

        $body = $this->streamFactory->createStream((string)$apiResponse->getStream());
        $response = $this->responseFactory->createResponse()
            ->withHeader('Cache-Control', 'private')
            ->withHeader('Content-Type', BackendUtils::getMimeType($fileName))
            ->withHeader('Content-Disposition', 'inline; filename="' . $fileName . '"')
            ->withHeader('Content-Length', (string)$body->getSize())
            ->withBody($body);

        throw new PropagateResponseException($response, 1714478502);
    }
}
