<?php
namespace ProtocolLive\TelegramBotLibrary\TblTraits;
use ProtocolLive\TelegramBotLibrary\TblObjects\{
  TblEntities,
  TblException,
  TblInputPollOptions,
  TblMarkup
};
use ProtocolLive\TelegramBotLibrary\TgEnums\{
  TgError,
  TgMethods,
  TgParseMode,
  TgPollType
};
use ProtocolLive\TelegramBotLibrary\TgObjects\{
  TgLimits,
  TgPoll
};
use ProtocolLive\TelegramBotLibrary\TgParams\TgReplyParams;

/**
 * @author Protocol Corporation Ltda.
 * @link https://github.com/ProtocolLive/TelegramBotLibrary
 * @version 2026.11.29.00
 */
trait TblPollTrait{
  /**
   * Use this method to send a native poll.
   * @param string $BusinessId Unique identifier of the business connection on behalf of which the message will be sent
   * @param int|string $Chat Unique identifier for the target chat or username of the target channel (in the format @channelusername)
   * @param int $Thread Unique identifier for the target message thread (topic) of a forum; for forum supergroups and private chats of bots with forum topic mode enabled only
   * @param string $Question Poll question, 1-300 characters
   * @param TgParseMode $ParseMode Mode for parsing entities in the question. See formatting options for more details. Currently, only custom emoji entities are allowed
   * @param TblEntities $Entities A list of special entities that appear in the poll question. It can be specified instead of question_parse_mode
   * @param TblInputPollOptions $Options A list of 2-10 answer options
   * @param bool $Anonymous If the poll needs to be anonymous, defaults to True
   * @param TgPollType $Type Poll type, “quiz” or “regular”, defaults to “regular”
   * @param bool $MultipleAnswers If the poll allows multiple answers, defaults to False
   * @param array $CorrectOptions A JSON-serialized list of monotonically increasing 0-based identifiers of the correct answer options, required for polls in quiz mode
   * @param string $Explanation Text that is shown when a user chooses an incorrect answer or taps on the lamp icon in a quiz-style poll, 0-200 characters with at most 2 line feeds after entities parsing
   * @param TgParseMode $ExplanationParseMode Mode for parsing entities in the explanation. See formatting options for more details.
   * @param TblEntities $ExplanationEntities A list of special entities that appear in the poll explanation. It can be specified instead of explanation_parse_mode
   * @param int $OpenPeriod Amount of time in seconds the poll will be active after creation, 5-600. Can't be used together with close_date.
   * @param int $CloseDate Point in time (Unix timestamp) when the poll will be automatically closed. Must be at least 5 and no more than 2628000 seconds in the future. Can't be used together with open_period.
   * @param bool $Closed If the poll needs to be immediately closed. This can be useful for poll preview.
   * @param bool $DisableNotification Sends the message silently. Users will receive a notification with no sound.
   * @param bool $Protect Protects the contents of the sent message from forwarding and saving
   * @param string $Effect Unique identifier of the message effect to be added to the message; for private chats only
   * @param TgReplyParams $Reply Description of the message to reply to
   * @param TblMarkup $Markup Additional interface options. A JSON-serialized object for an inline keyboard, custom reply keyboard, instructions to remove a reply keyboard or to force a reply from the user
   * @param bool $AllowPaid Allow up to 1000 messages per second, ignoring broadcasting limits for a fee of 0.1 Telegram Stars per message. The relevant Stars will be withdrawn from the bot's balance
   * @param bool $Revote If the poll allows to change chosen answer options, defaults to False for quizzes and to True for regular polls
   * @param bool $Shuffle If the poll options must be shown in random order
   * @param bool $AddOptions If answer options can be added to the poll after creation; not supported for anonymous polls and quizzes
   * @param bool $HideResultsUntilCloses If poll results must be shown only after the poll closes
   * @param string $Description Description of the poll to be sent, 0-1024 characters after entities parsing
   * @param string[] $Countries A JSON-serialized list of 0-12 two-letter ISO 3166-1 alpha-2 country codes indicating the countries from which users can vote in the poll; for channel chats only. Use “FT” as a country code to allow users with anonymous numbers to vote. If omitted or empty, then users from any country can participate in the poll.
   * @param bool $MembersOnly If voting is limited to users who have been members of the chat where the poll is being sent for more than 24 hours; for channel chats only
   * @return TgPoll The sent Message is returned.
   * @throws TblException
   * @link https://core.telegram.org/bots/api#sendpoll
   */
  public function PollSend(
    int|string $Chat,
    string $Question,
    TblInputPollOptions $Options,
    int|null $Thread = null,
    string|null $BusinessId = null,
    TgParseMode|null $ParseMode = null,
    TblEntities|null $Entities = null,
    bool $Anonymous = true,
    TgPollType|null $Type = null,
    bool $MultipleAnswers = false,
    array $CorrectOptions = [],
    string|null $Explanation = null,
    TgParseMode|null $ExplanationParseMode = null,
    TblEntities|null $ExplanationEntities = null,
    int|null $OpenPeriod = null,
    int|null $CloseDate = null,
    bool $Closed = false,
    bool $Revote = false,
    bool $Shuffle = false,
    bool $AddOptions = false,
    array $Countries = [],
    bool $MembersOnly = false,
    string|null $Description = null,
    TgParseMode|null $DescriptionParseMode = null,
    TblEntities|null $DescriptionEntities = null,
    bool $HideResultsUntilCloses = false,
    bool $DisableNotification = false,
    bool $Protect = false,
    bool $AllowPaid = false,
    string|null $Effect = null,
    TgReplyParams|null $Reply = null,
    TblMarkup|null $Markup = null
  ):TgPoll{
    if(mb_strlen(strip_tags($Question)) > TgLimits::PollQuestion):
      throw new TblException(
        TgError::LimitPollQuestion,
        'Question length exceeds ' . TgLimits::PollQuestion . ' characters'
      );
    endif;
    $Options->CheckMin();
    if($Explanation !== null
    and mb_strlen(strip_tags($Explanation)) > TgLimits::PollExplanation):
      throw new TblException(
        TgError::LimitPollExplanation,
        'Explanation length exceeds ' . TgLimits::PollExplanation . ' characters'
      );
    endif;
    $param['chat_id'] = $Chat;
    $param['question'] = $Question;
    $param['options'] = $Options->ToArray();
    $param['allows_revoting'] = $Revote;
    if($Thread > 0):
      $param['message_thread_id'] = $Thread;
    endif;
    if(empty($BusinessId) === false):
      $param['business_connection_id'] = $BusinessId;
    endif;
    //Similarity code: TgParseMode
    if($Entities instanceof TblEntities):
      $param['question_entities'] = $Entities->ToArray();
    elseif($ParseMode instanceof TgParseMode):
      if($ParseMode === TgParseMode::Markdown2):
        $param['question'] = preg_replace('/([>#+\-={}.!])/', '\\\\$1', $param['question']);
      endif;
      $param['question_parse_mode'] = $ParseMode->value;
    endif;
    if($Anonymous === false):
      $param['is_anonymous'] = false;
    endif;
    if($Type !== null):
      $param['type'] = $Type->value;
    endif;
    if($MultipleAnswers):
      $param['allows_multiple_answers'] = true;
    endif;
    if($AllowPaid):
      $param['allow_paid_broadcast'] = true;
    endif;
    if($Shuffle):
      $param['shuffle_options'] = true;
    endif;
    if(empty($Description) === false
    and strlen($Description) <= TgLimits::PollDescription):
      $param['description'] = $Description;
      //Similarity code: TgParseMode
      if($DescriptionEntities instanceof TblEntities):
        $param['description_entities'] = $DescriptionEntities->ToArray();
      elseif($DescriptionParseMode instanceof TgParseMode):
        if($DescriptionParseMode === TgParseMode::Markdown2):
          $param['description'] = preg_replace('/([>#+\-={}.!])/', '\\\\$1', $param['description']);
        endif;
        $param['description_parse_mode'] = $DescriptionParseMode->value ;
      endif;
    endif;
    if($AddOptions
    and $Type !== TgPollType::Quiz
    and $Anonymous === false):
      $param['allow_adding_options'] = true;
    endif;
    if($HideResultsUntilCloses):
      $param['hide_results_until_closes'] = true;
    endif;
    if($CorrectOptions !== []):
      $param['correct_option_ids'] = $CorrectOptions;
    endif;
    if($Countries !== []):
      $param['country_codes'] = $Countries;
    endif;
    if($Explanation !== null):
      $param['explanation'] = $Explanation;
      //Similarity code: TgParseMode
      if($ExplanationEntities instanceof TblEntities):
        $param['explanation_entities'] = $ExplanationEntities->ToArray();
      elseif($ExplanationParseMode instanceof TgParseMode):
        if($ExplanationParseMode === TgParseMode::Markdown2):
          $param['explanation'] = preg_replace('/([>#+\-={}.!])/', '\\\\$1', $param['explanation']);
        endif;
        $param['explanation_parse_mode'] = $ExplanationParseMode->value;
      endif;
    endif;
    if($OpenPeriod !== null):
      $param['open_period'] = $OpenPeriod;
    endif;
    if($CloseDate >= 5 and $CloseDate <= 2628000):
      $param['close_date'] = $CloseDate;
    endif;
    if($Closed):
      $param['is_closed'] = true;
    endif;
    if($MembersOnly):
      $param['members_only'] = true;
    endif;
    if($DisableNotification):
      $param['disable_notification'] = true;
    endif;
    if($Protect):
      $param['protect_content'] = true;
    endif;
    if($Effect !== null):
      $param['message_effect_id'] = $Effect;
    endif;
    if($Reply !== null):
      $param['reply_parameters'] = $Reply->ToArray();
    endif;
    if($Markup !== null):
      $param['reply_markup'] = $Markup->ToArray();
    endif;
    return new TgPoll($this->ServerMethod(TgMethods::PollSend, $param));
  }

  /**
   * Use this method to stop a poll which was sent by the bot.
   * @param int|string $Chat Unique identifier for the target chat or username of the target channel (in the format @channelusername)
   * @param int $Id Identifier of the original message with the poll
   * @param string $BusinessId Unique identifier of the business connection on behalf of which the message to be edited was sent
   * @param TblMarkup $Markup A object for a new message inline keyboard.
   * @return TgPoll The stopped Poll is returned.
   */
  public function PollStop(
    int|string $Chat,
    int $Id,
    string|null $BusinessId = null,
    TblMarkup|null $Markup = null
  ):TgPoll{
    $param['chat_id'] = $Chat;
    $param['message_id'] = $Id;
    if(empty($BusinessId) === false):
      $param['business_connection_id'] = $BusinessId;
    endif;
    if($Markup !== null):
      $param['reply_markup'] = $Markup->ToArray();
    endif;
    return new TgPoll($this->ServerMethod(TgMethods::PollStop, $param));
  }
}