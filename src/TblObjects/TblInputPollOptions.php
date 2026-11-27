<?php
namespace ProtocolLive\TelegramBotLibrary\TblObjects;
use ProtocolLive\TelegramBotLibrary\TblObjects\{
  TblEntities,
  TblException
};
use ProtocolLive\TelegramBotLibrary\TgEnums\{
  TgError,
  TgParseMode
};
use ProtocolLive\TelegramBotLibrary\TgObjects\TgLimits;

/**
 * This object contains information about one answer option in a poll to be sent.
 * @author Protocol Corporation Ltda.
 * @link https://github.com/ProtocolLive/TelegramBotLibrary
 * @link https://core.telegram.org/bots/api#inputpolloption
 * @version 2026.11.27.00
 */
final class TblInputPollOptions{
  private array $Options = [];

  /**
   * @throws TblException
   */
  public function __construct(
    string $Text,
    TgParseMode|null $ParseMode = null,
    TblEntities|null $Entities = null
  ){
    $this->Add($Text, $ParseMode, $Entities);
  }

  /**
   * @throws TblException
   */
  public function Add(
    string $Text,
    TgParseMode|null $ParseMode = null,
    TblEntities|null $Entities = null
  ):void{
    if(count($this->Options) === TgLimits::PollOptionsMax):
      throw new TblException(
        TgError::LimitPollOptionsMax,
        'Poll exceeds ' . TgLimits::PollOptionsMax . ' options'
      );
    endif;
    if(mb_strlen(strip_tags($Text)) > TgLimits::PollOptionText):
      throw new TblException(
        TgError::LimitPollOptionText,
        'Text length exceeds ' . TgLimits::PollOptionText . ' characters'
      );
    endif;
    $temp['text'] = $Text;
    TgParseMode::Build(func_get_args(), $temp);
    $this->Options[] = $temp;
  }

  /**
   * @throws TblException
   */
  public function CheckMin():void{
    if(count($this->Options) < TgLimits::PollOptionsMin):
      throw new TblException(
        TgError::LimitPollOptionsMin,
        'Poll must have ' . TgLimits::PollOptionsMin . ' options at least'
      );
    endif;
  }

  public function ToArray():array{
    return $this->Options;
  }
}