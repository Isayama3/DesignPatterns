<?php


namespace structural\Facade\FileConverter;


use structural\Facade\FileConverter\Compress\Compress;
use structural\Facade\FileConverter\Compress\Types\GZCompress;
use structural\Facade\FileConverter\Compress\Types\ZipCompress;
use structural\Facade\FileConverter\Converter\Audio\AudioConverter;
use structural\Facade\FileConverter\Converter\Audio\AudioTypes;
use structural\Facade\FileConverter\Converter\Converter;
use structural\Facade\FileConverter\Converter\Video\VideoConverter;
use structural\Facade\FileConverter\Converter\Video\VideoTypes;
use structural\Facade\FileConverter\FileScanner\Audio\MP3FileScanner;
use structural\Facade\FileConverter\FileScanner\FileScanner;
use structural\Facade\FileConverter\FileScanner\Video\MP4FileScanner;
use structural\Facade\FileConverter\Normalizer\Audio\AudioNormalizer;
use structural\Facade\FileConverter\Normalizer\Normalizer;
use structural\Facade\FileConverter\Normalizer\Video\VideoNormalizer;

class FileConverterFacade
{
    private string $file;
    private bool $isAudio = true;
    private FileScanner $fileScanner;
    private Normalizer $normalizer;
    private Converter $converter;
    private Compress $fileCompress;

    /**
     * FileConverterFacade constructor.
     * @param string $filePath
     * @throws CorruptedFileException
     */
    public function __construct(string $filePath)
    {
        $this->file = $filePath;
        $this->detectType();
        $this->load();
    }

    private function detectType()
    {
        if (preg_match('/\.(mp3|aa|aac)/',$this->file))
        {
            $this->fileScanner = new MP3FileScanner($this->file);
            $this->normalizer = new AudioNormalizer();
            $this->converter = new AudioConverter();
            $this->fileCompress = new ZipCompress();
        }elseif(preg_match('/\.(mp4|avi|flv)/',$this->file)){
            $this->fileScanner = new MP4FileScanner($this->file);
            $this->normalizer = new VideoNormalizer();
            $this->converter = new VideoConverter();
            $this->fileCompress = new GZCompress();
            $this->isAudio = false;
        }
    }

    /**
     * @throws CorruptedFileException
     */
    private function load()
    {
        if ($this->fileScanner->scan())
        {
            $this->normalizer->normalize($this->file);
        }else{
            throw new CorruptedFileException();
        }
    }

    public function convert()
    {
        if ($this->isAudio)
        {
            $this->converter->convert($this->file,AudioTypes::AUDIO_MP3,AudioTypes::AUDIO_AA);
        }else{
            $this->converter->convert($this->file,VideoTypes::AUDIO_MP4,VideoTypes::AUDIO_AVI);
            $this->fileCompress->compress($this->file);
        }

    }


}