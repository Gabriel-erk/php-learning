<?php

namespace AluraPlay\Mvc\Domain\Model;

use InvalidArgumentException;

class Video
{
    private ?int $id;
    private string $title;
    private string $url;
    private string $channelLogo;

    public function __construct(?int $id, string $title, string $url, string $channelLogo = '/img/logo.png')
    {
        $this->id = $id;
        $this->title = $title;
        $this->setUrl($url);
        $this->channelLogo = $channelLogo;
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function setId(int $id): void
    {
        if (is_null($this->id)) {
            $this->id = $id;
        }
    }

    public function getTitle(): string
    {
        return $this->title;
    }

    public function setTitle(string $title): void
    {
        $this->title = $title;
    }

    public function getUrl(): string
    {
        return $this->url;
    }

    /**
     * @throws InvalidArgumentException
     */
    public function setUrl(string $url): void
    {
        if (filter_var($url, FILTER_VALIDATE_URL) === false) {
            throw new InvalidArgumentException();
        }
        $this->url = $url;
    }

    public function getChannelLogo(): string
    {
        return $this->channelLogo;
    }

    public function setChannelLogo(string $channelLogo): void
    {
        if (filter_var($channelLogo, FILTER_VALIDATE_URL) === false) {
            throw new InvalidArgumentException();
        }
        $this->channelLogo = $channelLogo;
    }

}
