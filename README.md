# I/O Example Builder

I/O Example Builder helps students understand programming problems by designing input–output examples for [CodeRunner](https://marketplace.moodle.com/plugins/qtype_coderunner) questions. Students choose an input, predict the expected output, and explain which requirement or constraint the example tests.

## How the MVP works

1. The student enters an input and expected output and explains why the example is relevant to the problem.
2. If AI helped prepare the example, the student identifies the tool and uploads the relevant conversation as a UTF-8 `.txt` or `.md` file. Teachers can review the declaration and file.
3. The builder runs the teacher’s reference solution on the input and compares its output with the student’s prediction. Matching submissions can be shared immediately.
4. The shared library shows one entry per normalized input for each quiz question. Every student submission is recorded. Teachers can choose whether classmates see the expected output.

## Moodle components

The main component is `local_io_example_builder`. It uses CodeRunner with a configured Jobe sandbox. Install the [Quiz Integration](https://github.com/thinhnq-ibl/moodle-quizaccess_io_example_builder) component to enable the builder in individual quizzes.

## Project status

This repository introduces the MVP. Source code and Moodle installation packages will be added in a later update.
