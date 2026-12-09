<?php
    class Student
    {
        //proprties
        public string $studentId;
        public string $fullName;
        public string $gender;
        public int $birthYear;
        public float $scoreHtml;
        public float $scoreCss;
        public float $scorePhp;
        //constructor
        public function __construct(
            string $studentId,
            string $fullName,
            string $gender,
            int $birthYear,
            float $scoreHtml,
            float $scoreCss,
            float $scorePhp
        ){
            $this->studentId = $studentId;
            $this->fullName = $fullName;
            $this->gender = $gender;
            $this->birthYear = $birthYear;
            $this->scoreHtml = $scoreHtml;
            $this->scoreCss = $scoreCss;
            $this->scorePhp = $scorePhp;
        }
        //==Methods==
        public function getTotalScore(): float{
            return $this->scoreHtml
                +$this->scoreCss
                +$this->scorePhp;
        }

        //Hien thi thong tin sinh vien
        public function showInfor(): void
        {
            echo "
                <tr>
                    <td>{$this->studentId}</td>
                    <td>{$this->fullName}</td>
                    <td>{$this->gender}</td>
                    <td>{$this->birthYear}</td>
                    <td>{$this->scoreHtml}</td>
                    <td>{$this->scoreCss}</td>
                    <td>{$this->scorePhp}</td>
                    <td>{$this->getTotalScore()}</td>
                    <td>{$this->getAge()}</td>
                    <td>{$this->getRank()}</td>
                    <td>{$this->getScholarship()}</td>
                </tr>
            ";
        }
        //Tính tuổi của sinh viên
        public function getAge(){
            return date("Y")
                - $this->birthYear;
        }
        //Hiển Thị điểm trung binh của sinh vien
        public function getAverage(){
            return ($this->scoreHtml
                    + $this->scoreCss
                    + $this->scorePhp) / 3;
        }
        //Hiển thị xếp loại của sinh viên dựa trên điểm trung bình
        public function getRank(){
            $average = $this->getAverage();
            if($average >= 9.0){
                return "Xuất Sắc";
            }
            elseif($average >= 8.0){
                return "Giỏi";
            }
            elseif($average >= 6.5){
                return "Khá";
            }
            elseif($average >= 5.0){
                return "Trung Bình";
            }
            else{
                return "Yếu";
            }
        }
        //Kiểm tra sinh viên có đạt học bổng không
        public function getScholarship(){
            if($this->getAverage() >= 8.0){
                return "Có Hoc Bổng";
            }
            else{
                return "Không có học bổng";
            }
        }
    }
?>